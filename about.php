<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

require_login();

$pageTitle = 'O aplikaciji';

require __DIR__ . '/header.php';
?>

<main class="page-shell about-page">

    <section class="about-hero">
        <p class="eyebrow">CLASSROOM MANAGER</p>
        <h1>O aplikaciji</h1>
        <p>
            Classroom Manager je web aplikacija namijenjena
            jednostavnijem upravljanju učionicama, rasporedom
            nastave i obavijestima.
        </p>
    </section>

    <section class="about-section">
        <h2>O projektu</h2>
        <p>
            Cilj aplikacije je olakšati organizaciju nastave i
            komunikaciju između profesora i
            studenata kroz jedno centralizirano mjesto.
        </p>
    </section>

    <section class="about-section">
        <h2>Glavne mogućnosti</h2>

        <div class="about-features">

            <article class="about-feature">
                <h3>Upravljanje učionicama</h3>
                <p>
                    Administratori mogu pregledavati i upravljati
                    učionicama i njihovim kapacitetima.
                </p>
            </article>

            <article class="about-feature">
                <h3>Raspored nastave</h3>
                <p>
                    Korisnici mogu pregledavati raspored predavanja
                    i rezervacije učionica.
                </p>
            </article>

            <article class="about-feature">
                <h3>Obavijesti</h3>
                <p>
                    Profesori mogu objavljivati obavijesti,
                    a studenti pratiti važne informacije
                    vezane uz svoje predmete.
                </p>
            </article>

            <article class="about-feature">
                <h3>Korisničke uloge</h3>
                <p>
                    Aplikacija razlikuje administratore,
                    profesore i studente, pri čemu svaka uloga
                    ima odgovarajuće mogućnosti.
                </p>
            </article>

        </div>
    </section>

    <section class="about-section">
        <h2>Tehnologije</h2>
        <p>
            Aplikacija je izrađena korištenjem PHP-a, MySQL-a,
            HTML-a, CSS-a i JavaScripta.
        </p>
    </section>

</main>

<?php require __DIR__ . '/footer.php'; ?>
