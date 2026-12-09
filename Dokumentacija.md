# Classroom Manager - Dokumentacija projekta

## 1. Opis projekta

Classroom Manager je PHP web aplikacija za upravljanje učionicama, rezervacijama nastave i obavijestima. Aplikacija koristi MySQL bazu, vlastiti REST API u JSON formatu i EmailJS vanjski servis za slanje obavijesti e-poštom.

## 2. Korištene tehnologije

- PHP 8.2
- MySQL
- HTML, CSS i JavaScript
- Quill rich-text editor
- vlastiti REST API u JSON formatu
- JSON Schema za provjeru obavijesti
- EmailJS REST API
- XAMPP lokalno okruženje

## 3. Korištenje umjetne inteligencije

Tijekom izrade projekta umjetna inteligencija korištena je za isječke koda, objašnjenje programskih pojmova i istraživanje pojedinih rješenja.

Izvorni kod, sigurnosne provjere i prikladnost implementacije pregledana je i prilagođena vlastitim zahtjevima te je rad aplikacije provjeren u lokalnom razvojnom okruženju. AI se nije koristio kao zamjena za testiranje, razumijevanje aplikacije ili provjeru konačnog rada.

## 4. Korisničke uloge i ovlasti

### 4.1 Registrirani korisnik - student

- Registracija i prijava.
- Pregled profila i promjena lozinke.
- Odjava iz aplikacije.
- Pregled vlastitih pretplaćenih predmeta i rasporeda.
- Pregled objavljenih obavijesti iz relevantnih predmeta.
- Upravlja samo svojim profilom i lozinkom.

### 4.2 Profesor

- Upravljanje vlastitim rezervacijama.
- Izrada, uređivanje i brisanje vlastitih obavijesti.
- Spremanje nacrta obavijesti.
- Objavljivanje obavijesti za opće vijesti ili njegove predmetne vijesti.
- Ne može izmijeniti rezervacije i obavijesti drugih profesora.

### 4.3 Administrator

- Upravljanje svim rezervacijama.
- Upravljanje korisnicima, ulogama i aktivacijom računa.
- Dodavanje, uređivanje i brisanje učionica.
- Dodavanje, uređivanje i brisanje nekorištenih kategorija.
- Upravljanje svim obavijestima, neovisno o autoru.

## 5. Dokumentacija vlastitog REST API-ja

Osnovna putanja API-ja:

`http://localhost/ClassRoomManager/api/v1`

Sve krajnje točke vraćaju JSON i koriste strukturu:

```json
{
  "success": true,
  "data": {}
}
```

Pogreške imaju strukturu:

```json
{
  "success": false,
  "error": {
    "code": "NOT_FOUND",
    "message": "Notification not found."
  }
}
```

### 5.1 GET kategorije

**Putanja:** `GET /categories`

**Ovlasti:** javno dostupno.

**Odgovor:** lista kategorija.

```json
{
  "success": true,
  "data": [
    { "id": 1, "name": "Opće vijesti" },
    { "id": 2, "name": "Promjena rasporeda" }
  ]
}
```

### 5.2 GET lista obavijesti

**Putanja:** `GET /notifications?page=1&limit=10&category_id=1&subject_id=3&search=ispit`

**Ovlasti:** posjetitelj dobiva objavljene opće obavijesti; prijavljeni korisnik dobiva dopuštene objavljene obavijesti i vlastite/administratorove nacrte prema ulozi.

**Parametri:**

- `page` - pozitivan cijeli broj, zadana vrijednost 1;
- `limit` - između 1 i 100, zadana vrijednost 10;
- `category_id` - neobavezni pozitivan ID kategorije;
- `subject_id` - neobavezni pozitivan ID predmeta;
- `search` - neobavezni pojam, najviše 100 znakova.

**Primjer odgovora:**

```json
{
  "success": true,
  "data": [],
  "pagination": {
    "page": 1,
    "limit": 10,
    "total": 0,
    "total_pages": 0
  },
  "filters": {
    "category_id": null,
    "subject_id": null,
    "search": ""
  }
}
```

### 5.3 GET jedna obavijest

**Putanja:** `GET /notifications/{id}`

**Ovlasti:** javni korisnik može dohvatiti objavljenu opću obavijest. Student mora biti upisan na predmet obavijesti. Autor i administrator mogu dohvatiti vlastiti ili dopušteni nacrt.

**Statusni odgovori:**

- `200` - obavijest pronađena;
- `400` - nevaljan ID;
- `404` - obavijest ne postoji ili nije dostupna korisniku.

### 5.4 POST obavijest

**Putanja:** `POST /notifications`

**Ovlasti:** prijavljeni profesor ili administrator, uz CSRF token u zaglavlju `X-CSRF-Token`.

**Primjer zahtjeva:**

```json
{
  "title": "Novi termin predavanja",
  "summary": "Promjena termina za sljedeći tjedan",
  "message": "Predavanje je premješteno u drugu učionicu.",
  "category_id": 2,
  "subject_id": 3,
  "image": null,
  "is_draft": false
}
```

**Validacija:**

- `title` i `message` moraju sadržavati podatak pri objavljenoj obavijesti;
- `title` smije imati najviše 255 znakova;
- `summary` smije imati najviše 500 znakova;
- `category_id` i `subject_id` moraju postojati u bazi;
- profesor može koristiti samo svoje dodijeljene predmete;
- `is_draft` mora biti boolean;
- nijedno nepoznato polje nije dopušteno.

**Uspjeh:** HTTP `201`.

### 5.5 PATCH obavijest

**Putanja:** `PATCH /notifications/{id}`

**Ovlasti:** administrator ili autor obavijesti; profesor ne može uređivati tuđu obavijest.

**Primjer zahtjeva:**

```json
{
  "title": "Izmijenjen naslov",
  "is_draft": false
}
```

**Uspjeh:** HTTP `200`.

**Pogreške:** `400`, `403`, `404` i `401` prema vrsti zahtjeva.

### 5.6 DELETE obavijest

**Putanja:** `DELETE /notifications/{id}`

**Ovlasti:** administrator ili autor obavijesti.

**Uspjeh:** HTTP `204` bez tijela odgovora.

**Pogreške:** `400`, `401`, `403` ili `404`.

### 5.7 JSON Schema

JSON Schema nalazi se u:

`api/v1/schemas/notification.schema.json`

Validacija se izvodi u `api/v1/schema_validator.php` i koristi se za POST i PATCH zahtjeve.

## 6. Integracija EmailJS vanjskog API-ja

### 6.1 Namjena

EmailJS se koristi za slanje obavijesti relevantnim aktivnim studentima nakon objave obavijesti ili promjene postojeće objavljene obavijesti. Nacrti i nepromijenjene objave ne pokreću slanje.

### 6.2 Odabir primatelja

- Opće obavijesti šalju se svim aktivnim korisnicima s ulogom `Student`.
- Predmetne obavijesti šalju se aktivnim studentima upisanima u predmet obavijesti.
- Povezivanje obavlja tablica `user_subjects`.

### 6.3 Slanje zahtjeva

EmailJS REST API koristi:

- HTTP metodu `POST`;
- URL `https://api.emailjs.com/api/v1.0/email/send`;
- JSON `Content-Type`;
- timeout veze od 4 sekunde i timeout zahtjeva od 12 sekundi;
- jedinstven BCC email po obavijesti radi zaštite adresa primatelja.

Autor obavijesti se šalje kao `to_email`, a relevantni studenti kao `bcc_email`.

### 6.4 Template varijable

Template mora definirati:

- `to_email`;
- `bcc_email`;
- `notification_title`;
- `notification_message`.

Primjer templatea:

```text
Subject: {{notification_title}}

{{notification_message}}

Classroom Manager
```

To Email mora biti postavljen na `{{to_email}}`, a Bcc na `{{bcc_email}}`.

### 6.5 Obrada pogrešaka

Aplikacija obrađuje situacije:

- nema relevantnih aktivnih studenata;
- EmailJS nije konfiguriran;
- EmailJS ne odgovara u roku;
- EmailJS vraća HTTP ili provider pogrešku;

Obavijest ostaje spremljena u bazi neovisno o uspjehu slanja emaila.

## 7. ER dijagram i baza podataka

ER dijagram nalazi se u datoteci:

`Baza_ER_dijagram.PNG`

Baza sadrži tablice:

- `users` - korisnički računi i uloge;
- `subjects` - nastavni predmeti;
- `classrooms` - učionice i kapacitet;
- `categories` - kategorije obavijesti;
- `user_subjects` - vezna tablica korisnika i predmeta;
- `reservations` - rezervacije učionica;
- `notifications` - objave, nacrti i povijesne obavijesti.

Izvoz baze nalazi se u `classroommanager.sql`.

## 8. Screenshots

Sljedeće datoteke nalaze se u folderu `Screenshots`:

- `prijava.PNG` - stranica prijave;
- `moj_profil.PNG` - korisnički profil;
- `admin_panel.PNG` - administratorsko sučelje;
- `raspored.PNG` - prikaz rasporeda;
- `kreiranje_rezervacije.PNG` - kreiranje rezervacije;
- `obavjest.PNG` - prikaz obavijesti.

## 9. Testni scenariji

| # | Scenarij | Očekivani rezultat | Rezultat |
|---|---|---|---|
| 1 | Registracija s valjanim podacima | Nastaje Student račun i korisnik se preusmjerava na profil | Radi - potvrđeno ručno |
| 2 | Registracija s nevaljanim podacima | Zapis se ne stvara i prikazuje se poruka pogreške | Radi - potvrđeno ručno |
| 3 | Registracija postojećeg e-maila | Dupliciranje se sprječava jedinstvenim ključem | Radi - potvrđeno ručno |
| 4 | Prijava s ispravnom lozinkom | Sesija se obnavlja i otvorava se profil | Radi - potvrđeno ručno |
| 5 | Prijava s pogrešnom lozinkom | Pristup se odbija bez otkrivanja postoji li račun | Radi - potvrđeno ručno |
| 6 | Student pristupa admin panelu | HTTP 403 i poruka o zabranjenom pristupu | Radi - potvrđeno ručno |
| 7 | Dodavanje učionice | Učionica se dodaje uz pozitivan jedinstveni kapacitet/oznaku | Radi - potvrđeno ručno |
| 8 | Uređivanje učionice | Kapacitet ne smije biti manji od postojećih rezervacija | Radi - potvrđeno ručno |
| 9 | Brisanje učionice s rezervacijama | Rezervacije i učionica se brišu u transakciji | Radi - potvrđeno ručno |
| 10 | Dodavanje kategorije | Jedinstvena nova kategorija se sprema | Radi - potvrđeno ručno |
| 11 | Brisanje zauzete kategorije | Brisanje se odbija dok kategorija ima obavijesti | Radi - potvrđeno ručno |
| 12 | Stvaranje i objavljivanje obavijesti | Obavijest se sprema, prikazuje relevantnim korisnicima i pokušava slanje EmailJS-a | Radi - potvrđeno ručno |
| 13 | Spremanje nacrta | `is_draft = 1`, nacrt se ne objavljuje i ne šalje EmailJS | Radi - potvrđeno ručno |
| 14 | Professor uređuje tuđu obavijest | HTTP 403 za uređivanje i brisanje tuđeg zapisa | Radi - potvrđeno ručno |
| 15 | Administrator upravlja obavijestima | Administrator može uređivati i brisati sve obavijesti | Radi - potvrđeno ručno |
| 16 | Pristup neobjavljenoj obavijesti | Nacrt ne može dohvatiti neovlašteni korisnik | Radi - potvrđeno ručno |
| 17 | Filtriranje i straničenje obavijesti | API vraća filtrirane podatke i ispravnu metainformaciju stranice | Radi - potvrđeno ručno |
| 18 | Kreiranje rezervacije | Očekivani broj studenata mora biti pozitivan i ispod kapaciteta | Radi - potvrđeno ručno |
| 19 | Preklapanje rezervacija | Zauzet termin se odbija | Radi - potvrđeno ručno |
| 20 | Administrator mijenja tuđu rezervaciju | Administrator može mijenjati i otkazati rezervaciju profesora | Radi - potvrđeno ručno |
| 21 | Nedostupan vanjski API | Obavijest ostaje spremljena, korisnik vidi upozorenje o neuspjelom EmailJS slanju | Radi - potvrđeno ručno |
| 22 | Nevaljan JSON API zahtjev | API vraća 400 `INVALID_JSON` | Radi - potvrđeno ručno |
| 23 | Nevaljan API ID/field | API vraća 400 i opis pogreške ili JSON Schema detalje | Radi - potvrđeno ručno |
| 24 | API poziv bez ovlasti | Neprijavljeni korisnik dobiva 401; nedovoljna uloga dobiva 403 | Radi - potvrđeno ručno |
| 25 | API dohvat nepostojećeg zapisa | API vraća 404 `NOT_FOUND` | Radi - potvrđeno ručno |
| 26 | Nedopuštena ili prevelika datoteka | `.php`, `.exe`, nepoznati MIME ili slika veća od 5 MB se odbija | Radi - potvrđeno ručno |
| 27 | Odjava i promjena lozinke | Sesija se zatvara, nova lozinka se sprema hashom i stara lozinka prestaje vrijediti | Radi - potvrđeno ručno |
| 28 | Mobilni prikaz | Stranice se prilagođavaju uskoj širini bez preklapanja | Radi - potvrđeno ručno |
