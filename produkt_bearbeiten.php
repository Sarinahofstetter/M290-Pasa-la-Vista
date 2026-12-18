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
    $alter_bild_pfad = $produkt['bild_pfad'];
    [$produkt, $fehler] = produkt_pruefen($_POST);
    $produkt['bild_pfad'] = $alter_bild_pfad; // ohne neues Bild bleibt das alte
    [$bild_endung, $bild_fehler] = bild_pruefen($_FILES['bild'] ?? null);
    if ($bild_fehler) {
        $fehler[] = $bild_fehler;
    }

    if (!$fehler) {
        $neuer_bild_pfad = null;
        try {
            if ($bild_endung) {
                $neuer_bild_pfad = bild_speichern($_FILES['bild'], $id, $bild_endung);
                $produkt['bild_pfad'] = $neuer_bild_pfad;
            }
            $stmt = $pdo->prepare(
                'UPDATE produkt
                 SET produktname = ?, beschreibung = ?, preis_chf = ?, packungsgroesse = ?, produktstatus = ?,
                     kategorie_nr = ?, anlass_nr = ?, lieferanten_id = ?, bild_pfad = ?
                 WHERE produkt_nr = ?'
            );
            // Die Werte aus dem Formular plus die Produktnummer für das WHERE
            $stmt->execute([...produkt_werte($produkt), $id]);

            // Neues Bild gespeichert? Dann das alte hochgeladene Bild aufräumen
            if ($neuer_bild_pfad) {
                upload_loeschen($alter_bild_pfad);
            }
            weiterleiten('index.php?meldung=geaendert');
        } catch (Exception $ex) {
            upload_loeschen($neuer_bild_pfad);
            $produkt['bild_pfad'] = $alter_bild_pfad;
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
