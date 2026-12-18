<?php
// Hilfsfunktionen, die alle Seiten brauchen.

// Erlaubte Werte für den Produktstatus (gleich wie das ENUM in der Datenbank)
const STATUS_WERTE = ['erhältlich', 'ausverkauft', 'vorübergehend nicht lieferbar'];

// Schützt jede Ausgabe vor XSS: Aus <script> wird harmloser Text.
function e($wert): string
{
    return htmlspecialchars((string) ($wert ?? ''), ENT_QUOTES, 'UTF-8');
}

// Leitet auf eine andere Seite weiter und beendet das Skript.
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
    <a href="index.php" class="logo"><img src="img/logo.png" alt="Pasta La Vista"></a>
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
        // Der Bildpfad kommt nicht aus einem Textfeld, sondern vom Datei-Upload (siehe bild_speichern)
        'bild_pfad'       => '',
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
        ($p['bild_pfad'] ?? '') === '' ? null : $p['bild_pfad'],
    ];
}

// ---------------------------------------------------------------------------
// Bild-Upload
// ---------------------------------------------------------------------------

// Hochgeladene Bilder landen in httpdocs/uploads (steht in .gitignore,
// damit sie beim "Pull Updates" in Plesk nicht stören).
const UPLOAD_ORDNER = 'uploads';
const MAX_BILD_GROESSE = 2 * 1024 * 1024; // 2 MB

// Prüft die hochgeladene Datei, BEVOR etwas gespeichert wird.
// Gibt zurück: [Dateiendung oder null wenn kein Bild gewählt, Fehlermeldung oder null]
function bild_pruefen(?array $datei): array
{
    if ($datei === null || $datei['error'] === UPLOAD_ERR_NO_FILE) {
        return [null, null]; // kein Bild gewählt, ist erlaubt
    }
    if ($datei['error'] === UPLOAD_ERR_INI_SIZE || $datei['error'] === UPLOAD_ERR_FORM_SIZE
        || $datei['size'] > MAX_BILD_GROESSE) {
        return [null, 'Das Bild ist zu gross (max. 2 MB).'];
    }
    if ($datei['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($datei['tmp_name'])) {
        return [null, 'Das Hochladen des Bildes hat nicht geklappt.'];
    }

    // Nicht der Dateiendung trauen, sondern den Inhalt prüfen
    $info = @getimagesize($datei['tmp_name']);
    $erlaubt = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
    if ($info === false || !isset($erlaubt[$info['mime']])) {
        return [null, 'Bitte ein Bild im Format JPG, PNG, WEBP oder GIF wählen.'];
    }
    return [$erlaubt[$info['mime']], null];
}

// Verschiebt das hochgeladene Bild in den Upload-Ordner und gibt den Pfad für die Datenbank zurück.
function bild_speichern(array $datei, int $produkt_nr, string $endung): string
{
    $ordner = __DIR__ . '/' . UPLOAD_ORDNER;
    if (!is_dir($ordner) && !mkdir($ordner, 0755, true)) {
        throw new RuntimeException('Upload-Ordner konnte nicht erstellt werden.');
    }
    // Zeitstempel im Namen, damit der Browser nach einem Bildwechsel nicht das alte Bild aus dem Cache zeigt
    $name = 'produkt_' . $produkt_nr . '_' . time() . '.' . $endung;
    if (!move_uploaded_file($datei['tmp_name'], $ordner . '/' . $name)) {
        throw new RuntimeException('Bild konnte nicht gespeichert werden.');
    }
    return UPLOAD_ORDNER . '/' . $name;
}

// Löscht ein hochgeladenes Bild. Bilder aus img/ (die im Git-Repo liegen) werden nie gelöscht.
function upload_loeschen(?string $pfad): void
{
    if ($pfad === null || !str_starts_with($pfad, UPLOAD_ORDNER . '/')) {
        return;
    }
    $datei = __DIR__ . '/' . UPLOAD_ORDNER . '/' . basename($pfad);
    if (is_file($datei)) {
        unlink($datei);
    }
}
