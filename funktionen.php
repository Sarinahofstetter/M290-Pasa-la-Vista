<?php

// Erlaubte Werte für den Produktstatus
const STATUS_WERTE = ['erhältlich', 'ausverkauft', 'vorübergehend nicht lieferbar'];

// Schützt jede Ausgabe vor XSS: Aus <script> wird harmloser Text.
function e($wert): string
{
    return htmlspecialchars((string) ($wert ?? ''), ENT_QUOTES, 'UTF-8');
}


function weiterleiten(string $ziel): void
{
    header('Location: ' . $ziel);
    exit;
}

// HTML-Anfang, der auf jeder Seite gleich ist.
function seiten_kopf(string $titel): void
{
?>
    <!DOCTYPE html>
    <html lang="de">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= e($titel) ?> | Pasta La Vista</title>
        <link rel="stylesheet" href="style.css">
    </head>

    <body>
        <header class="kopf">
            <a href="index.php" class="logo">Pasta La Vista</a>
            <nav>
                <a href="index.php">Produkte</a>
                <a href="produkt_neu.php">Neues Produkt</a>
            </nav>
        </header>
        <main>
            <h1><?= e($titel) ?></h1>
        <?php
    }

    // HTML-Ende, das auf jeder Seite gleich ist.
    function seiten_fuss(): void
    {
        ?>
        </main>
        <script src="script.js"></script>
    </body>

    </html>
<?php
<<<<<<< HEAD
=======
}

// HTML-Ende, das auf jeder Seite gleich ist.
function seiten_fuss(): void
{
    ?>
</main>
<script src="script.js"></script>
</body>
</html>
<?php
}

// Lädt die Einträge für die Dropdowns im Formular
function lade_auswahllisten(PDO $pdo): array
{
    return [
        'kategorien'  => $pdo->query('SELECT kategorie_nr, bezeichnung FROM kategorie ORDER BY bezeichnung')->fetchAll(),
        'anlaesse'    => $pdo->query('SELECT anlass_nr, anlassname FROM anlass ORDER BY anlass_nr')->fetchAll(),
        'lieferanten' => $pdo->query('SELECT lieferanten_id, firmenname FROM lieferant ORDER BY firmenname')->fetchAll(),
    ];
}

// Liest die Formularfelder aus und prüft sie.
// Gibt zurück: [die bereinigten Werte, eine Liste mit Fehlermeldungen]
function produkt_pruefen(array $eingabe): array
{
    $p = [
        'produktname'     => trim($eingabe['produktname'] ?? ''),
        'beschreibung'    => trim($eingabe['beschreibung'] ?? ''),
        'preis_chf'       => str_replace(',', '.', trim($eingabe['preis_chf'] ?? '')),
        'packungsgroesse' => trim($eingabe['packungsgroesse'] ?? ''),
        'produktstatus'   => $eingabe['produktstatus'] ?? '',
        'kategorie_nr'    => (int) ($eingabe['kategorie_nr'] ?? 0),
        // Anlass ist freiwillig: leeres Feld wird zu NULL
        'anlass_nr'       => ($eingabe['anlass_nr'] ?? '') === '' ? null : (int) $eingabe['anlass_nr'],
        'lieferanten_id'  => (int) ($eingabe['lieferanten_id'] ?? 0),
        'bild_pfad'       => trim($eingabe['bild_pfad'] ?? ''),
    ];

    $fehler = [];
    if ($p['produktname'] === '' || mb_strlen($p['produktname']) > 100) {
        $fehler[] = 'Bitte einen Produktnamen eingeben (max. 100 Zeichen).';
    }
    if (mb_strlen($p['beschreibung']) > 255) {
        $fehler[] = 'Die Beschreibung darf höchstens 255 Zeichen lang sein.';
    }
    if (!is_numeric($p['preis_chf']) || $p['preis_chf'] < 0 || $p['preis_chf'] > 9999.99) {
        $fehler[] = 'Bitte einen gültigen Preis eingeben (0.00 bis 9999.99).';
    }
    if ($p['packungsgroesse'] === '' || mb_strlen($p['packungsgroesse']) > 20) {
        $fehler[] = 'Bitte eine Packungsgrösse eingeben (max. 20 Zeichen).';
    }
    if (!in_array($p['produktstatus'], STATUS_WERTE, true)) {
        $fehler[] = 'Bitte einen gültigen Status wählen.';
    }
    if ($p['kategorie_nr'] < 1) {
        $fehler[] = 'Bitte eine Kategorie wählen.';
    }
    if ($p['lieferanten_id'] < 1) {
        $fehler[] = 'Bitte einen Lieferanten wählen.';
    }
    if (mb_strlen($p['bild_pfad']) > 255) {
        $fehler[] = 'Der Bildpfad darf höchstens 255 Zeichen lang sein.';
>>>>>>> dc74a5bcde6554841d1f28cf9ab57bc720bbae92
    }

    // Lädt die Einträge für die Dropdowns im Formular (Kategorie, Anlass, Lieferant).
    function lade_auswahllisten(PDO $pdo): array
    {
        return [
            'kategorien'  => $pdo->query('SELECT kategorie_nr, bezeichnung FROM kategorie ORDER BY bezeichnung')->fetchAll(),
            'anlaesse'    => $pdo->query('SELECT anlass_nr, anlassname FROM anlass ORDER BY anlass_nr')->fetchAll(),
            'lieferanten' => $pdo->query('SELECT lieferanten_id, firmenname FROM lieferant ORDER BY firmenname')->fetchAll(),
        ];
    }

<<<<<<< HEAD
    // Liest die Formularfelder aus und prüft sie.
    // Gibt zurück: [die bereinigten Werte, eine Liste mit Fehlermeldungen]
    function produkt_pruefen(array $eingabe): array
    {
        $p = [
            'produktname'     => trim($eingabe['produktname'] ?? ''),
            'beschreibung'    => trim($eingabe['beschreibung'] ?? ''),
            'preis_chf'       => str_replace(',', '.', trim($eingabe['preis_chf'] ?? '')),
            'packungsgroesse' => trim($eingabe['packungsgroesse'] ?? ''),
            'produktstatus'   => $eingabe['produktstatus'] ?? '',
            'kategorie_nr'    => (int) ($eingabe['kategorie_nr'] ?? 0),
            // Anlass ist freiwillig: leeres Feld wird zu NULL
            'anlass_nr'       => ($eingabe['anlass_nr'] ?? '') === '' ? null : (int) $eingabe['anlass_nr'],
            'lieferanten_id'  => (int) ($eingabe['lieferanten_id'] ?? 0),
            'bild_pfad'       => trim($eingabe['bild_pfad'] ?? ''),
        ];

        $fehler = [];
        if ($p['produktname'] === '' || mb_strlen($p['produktname']) > 100) {
            $fehler[] = 'Bitte einen Produktnamen eingeben (max. 100 Zeichen).';
        }
        if (mb_strlen($p['beschreibung']) > 255) {
            $fehler[] = 'Die Beschreibung darf höchstens 255 Zeichen lang sein.';
        }
        if (!is_numeric($p['preis_chf']) || $p['preis_chf'] < 0 || $p['preis_chf'] > 9999.99) {
            $fehler[] = 'Bitte einen gültigen Preis eingeben (0.00 bis 9999.99).';
        }
        if ($p['packungsgroesse'] === '' || mb_strlen($p['packungsgroesse']) > 20) {
            $fehler[] = 'Bitte eine Packungsgrösse eingeben (max. 20 Zeichen).';
        }
        if (!in_array($p['produktstatus'], STATUS_WERTE, true)) {
            $fehler[] = 'Bitte einen gültigen Status wählen.';
        }
        if ($p['kategorie_nr'] < 1) {
            $fehler[] = 'Bitte eine Kategorie wählen.';
        }
        if ($p['lieferanten_id'] < 1) {
            $fehler[] = 'Bitte einen Lieferanten wählen.';
        }
        if (mb_strlen($p['bild_pfad']) > 255) {
            $fehler[] = 'Der Bildpfad darf höchstens 255 Zeichen lang sein.';
        }

        return [$p, $fehler];
    }

    // Die Werte in der Reihenfolge, wie sie INSERT und UPDATE brauchen.
    function produkt_werte(array $p): array
    {
        return [
            $p['produktname'],
            $p['beschreibung'] === '' ? null : $p['beschreibung'],
            $p['preis_chf'],
            $p['packungsgroesse'],
            $p['produktstatus'],
            $p['kategorie_nr'],
            $p['anlass_nr'],
            $p['lieferanten_id'],
            $p['bild_pfad'] === '' ? null : $p['bild_pfad'],
        ];
    }
=======
// Die Werte in der Reihenfolge, wie sie INSERT und UPDATE brauchen
function produkt_werte(array $p): array
{
    return [
        $p['produktname'],
        $p['beschreibung'] === '' ? null : $p['beschreibung'],
        $p['preis_chf'],
        $p['packungsgroesse'],
        $p['produktstatus'],
        $p['kategorie_nr'],
        $p['anlass_nr'],
        $p['lieferanten_id'],
        $p['bild_pfad'] === '' ? null : $p['bild_pfad'],
    ];
}
>>>>>>> dc74a5bcde6554841d1f28cf9ab57bc720bbae92
