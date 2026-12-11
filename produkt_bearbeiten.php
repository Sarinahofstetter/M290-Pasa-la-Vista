<?php
// Bestehendes Produkt ändern (UPDATE).

require __DIR__ . '/db.php';
require __DIR__ . '/funktionen.php';

$pdo = db();

// Welches Produkt? Die Nummer kommt aus der Adresse: produkt_bearbeiten.php?id=5
$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM produkt WHERE produkt_nr = ?');
$stmt->execute([$id]);
$produkt = $stmt->fetch();

if (!$produkt) {
    http_response_code(404);
    seiten_kopf('Produkt nicht gefunden');
    echo '<p>Dieses Produkt gibt es nicht. <a href="index.php">Zurück zur Übersicht</a></p>';
    seiten_fuss();
    exit;
}

$auswahl = lade_auswahllisten($pdo);
$fehler  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$produkt, $fehler] = produkt_pruefen($_POST);

    if (!$fehler) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE produkt
                 SET produktname = ?, beschreibung = ?, preis_chf = ?, packungsgroesse = ?, produktstatus = ?,
                     kategorie_nr = ?, anlass_nr = ?, lieferanten_id = ?, bild_pfad = ?
                 WHERE produkt_nr = ?'
            );
            // Die Werte aus dem Formular plus die Produktnummer für das WHERE
            $stmt->execute([...produkt_werte($produkt), $id]);
            weiterleiten('index.php?meldung=geaendert');
        } catch (PDOException $ex) {
            $fehler[] = $ex->getCode() === '23000'
                ? 'Kategorie, Anlass oder Lieferant ist ungültig.'
                : 'Speichern hat nicht geklappt.';
        }
    }
}

seiten_kopf('Produkt bearbeiten: ' . $produkt['produktname']);
$knopf_text = 'Änderungen speichern';
require __DIR__ . '/produkt_formular.php';
seiten_fuss();
