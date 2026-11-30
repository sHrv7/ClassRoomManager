<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';
$user = current_user();
$pageTitle = $pageTitle ?? APP_NAME;
?>
<!doctype html>
<html lang="hr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="assets/style.css">
    <?php if (($pageTitle ?? '') === 'Raspored'): ?>
        <link rel="stylesheet" href="assets/timetable.css">
    <?php endif; ?>
    <?php if (($pageTitle ?? '') === 'My reservations'): ?>
        <link rel="stylesheet" href="assets/reservations.css">
    <?php endif; ?>
    <?php if (in_array($pageTitle ?? '', ['Obavijesti', 'Obavijest'], true)): ?>
        <link rel="stylesheet" href="assets/notifications.css">
    <?php endif; ?>
    <?php if (($pageTitle ?? '') === 'Nova objava'): ?>
        <link rel="stylesheet" href="assets/create_post.css?v=1">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.snow.css">
    <?php endif; ?>
    <?php if (($pageTitle ?? '') === 'Uredi obavijest'): ?>
        <link rel="stylesheet" href="assets/create_post.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.snow.css">
    <?php endif; ?>
    <?php if (($pageTitle ?? '') === 'O aplikaciji'): ?>
        <link rel="stylesheet" href="assets/about.css">
    <?php endif; ?>
</head>
<body>
<header class="site-header">
    <a class="brand" href="index.php"><span class="brand-mark" aria-hidden="true">CM</span> Classroom Manager</a>
    <nav aria-label="Glavna navigacija">
        <a href="index.php">Početna</a>
        <a href="notifications.php">Obavjesti</a>
        <?php if ($user): ?>
            <a href="timetable.php">Raspored</a>
            <?php if ($user['Role'] === 'Professor'): ?>
                <a href="reservations.php">Moje rezervacije</a>
            <?php endif; ?>
            <?php if ($user['Role'] === 'Admin'): ?>
                <a href="reservations.php">Rezervacije</a>
            <?php endif; ?>
            <a href="profile.php">Moj profil</a>
            <?php if ($user['Role'] === 'Admin'): ?>
                <a href="admin.php">Admin panel</a>
            <?php endif; ?>
        <?php else: ?>
            <a href="login.php">Prijava</a>
            <a class="nav-register" href="register.php">Registracija</a>
        <?php endif; ?>
        <a href="about.php">O aplikaciji</a>
    </nav>
</header>
<main class="page-shell">