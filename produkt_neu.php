<?php
// Neues Produkt hinzufügen (INSERT).

require __DIR__ . '/db.php';
require __DIR__ . '/funktionen.php';

$pdo = db();

$auswahl = lade_auswahllisten($pdo);
$fehler  = [];

// Startwerte für ein leeres Formular
$produkt = [
    'produktname' => '', 'beschreibung' => '', 'preis_chf' => '', 'packungsgroesse' => '',
    'produktstatus' => 'erhältlich', 'kategorie_nr' => 0, 'anlass_nr' => null,
    'lieferanten_id' => 0, 'bild_pfad' => '',
];

// Wurde das Formular abgeschickt?
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$produkt, $fehler] = produkt_pruefen($_POST);
    [$bild_endung, $bild_fehler] = bild_pruefen($_FILES['bild'] ?? null);
    if ($bild_fehler) {
        $fehler[] = $bild_fehler;
    }

    if (!$fehler) {
        $bild_pfad = null;
        try {
            // Transaktion: Produkt und Bildpfad werden zusammen gespeichert oder gar nicht
            $pdo->beginTransaction();

            // Prepared Statement: Die ? werden sicher durch die Werte ersetzt (Schutz vor SQL-Injection)
            $stmt = $pdo->prepare(
                'INSERT INTO produkt (produktname, beschreibung, preis_chf, packungsgroesse, produktstatus,
                                      kategorie_nr, anlass_nr, lieferanten_id, bild_pfad)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute(produkt_werte($produkt));
            $neue_nr = (int) $pdo->lastInsertId(); // die Nummer, die AUTO_INCREMENT vergeben hat

            if ($bild_endung) {
                $bild_pfad = bild_speichern($_FILES['bild'], $neue_nr, $bild_endung);
                $pdo->prepare('UPDATE produkt SET bild_pfad = ? WHERE produkt_nr = ?')
                    ->execute([$bild_pfad, $neue_nr]);
            }

            $pdo->commit();
            weiterleiten('index.php?meldung=neu');
        } catch (Exception $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            upload_loeschen($bild_pfad);
            // 23000 = ein Fremdschlüssel zeigt ins Leere (z.B. Kategorie gibt es nicht)
            $fehler[] = $ex->getCode() === '23000'
                ? 'Kategorie, Anlass oder Lieferant ist ungültig.'
                : 'Speichern hat nicht geklappt.';
        }
    }
}

seiten_kopf('Neues Produkt');
$knopf_text = 'Produkt hinzufügen';
require __DIR__ . '/produkt_formular.php';
seiten_fuss();
