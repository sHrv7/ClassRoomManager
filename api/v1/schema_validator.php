
<?php

function validate_notification_schema(array $data): array
{
    $schemaPath = __DIR__ . '/schemas/notification.schema.json';

    if (!is_file($schemaPath)) {
        throw new RuntimeException('JSON Schema file not found.');
    }

    $schemaContent = file_get_contents($schemaPath);

    if ($schemaContent === false) {
        throw new RuntimeException('Could not read JSON Schema file.');
    }

    $schema = json_decode($schemaContent, true);

    if (!is_array($schema)) {
        throw new RuntimeException('Invalid JSON Schema file.');
    }

    return validate_schema_rules($data, $schema);
}


function validate_schema_rules($data, array $schema, string $path = 'data'): array
{
    $errors = [];

    // Type validation
    if (isset($schema['type'])) {
        $types = (array) $schema['type'];
        $valid = false;

        foreach ($types as $type) {
            $valid = match ($type) {
                'object' => is_array($data),
                'string' => is_string($data),
                'integer' => is_int($data),
                'boolean' => is_bool($data),
                'null' => $data === null,
                default => false
            };

            if ($valid) {
                break;
            }
        }

        if (!$valid) {
            return ["$path has an invalid type."];
        }
    }

    // Required properties
    if (isset($schema['required']) && is_array($data)) {
        foreach ($schema['required'] as $required) {
            if (!array_key_exists($required, $data)) {
                $errors[] = "$path.$required is required.";
            }
        }
    }

    // Additional properties
    if (($schema['additionalProperties'] ?? true) === false
        && isset($schema['properties'])
        && is_array($data)) {

        foreach ($data as $key => $value) {
            if (!array_key_exists($key, $schema['properties'])) {
                $errors[] = "$path.$key is not allowed.";
            }
        }
    }

    // Property validation
    if (isset($schema['properties']) && is_array($data)) {
        foreach ($schema['properties'] as $property => $rules) {
            if (!array_key_exists($property, $data)) {
                continue;
            }

            $value = $data[$property];

            $errors = array_merge(
                $errors,
                validate_schema_rules(
                    $value,
                    $rules,
                    "$path.$property"
                )
            );
        }
    }

    // String length
    if (is_string($data)) {
        $length = function_exists('mb_strlen')
            ? mb_strlen($data, 'UTF-8')
            : strlen($data);

        if (isset($schema['minLength']) && $length < $schema['minLength']) {
            $errors[] = "$path is too short.";
        }

        if (isset($schema['maxLength']) && $length > $schema['maxLength']) {
            $errors[] = "$path is too long.";
        }
    }

    // Numeric minimum
    if (is_int($data) || is_float($data)) {
        if (isset($schema['minimum']) && $data < $schema['minimum']) {
            $errors[] = "$path is below the minimum value.";
        }
    }

    // Constant value
    if (array_key_exists('const', $schema) && $data !== $schema['const']) {
        $errors[] = "$path has an invalid value.";
    }

    // allOf conditions
    if (isset($schema['allOf'])) {
        foreach ($schema['allOf'] as $rule) {
            $errors = array_merge(
                $errors,
                validate_schema_rules($data, $rule, $path)
            );
        }
    }

    // Conditional if / then / else
    if (isset($schema['if'])) {
        $conditionErrors = validate_schema_rules($data, $schema['if'], $path);

        $branch = empty($conditionErrors)
            ? ($schema['then'] ?? [])
            : ($schema['else'] ?? []);

        $errors = array_merge(
            $errors,
            validate_schema_rules($data, $branch, $path)
        );
    }

    return $errors;
}
