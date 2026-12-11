<?php
// Produkt löschen (DELETE). Diese Seite zeigt nichts an, sie löscht nur und leitet zurück.

require __DIR__ . '/db.php';
require __DIR__ . '/funktionen.php';

$pdo = db();

// Löschen nur per POST (Formular), nie über einen einfachen Link
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    weiterleiten('index.php');
}

$id = (int) ($_POST['id'] ?? 0);

try {
    $stmt = $pdo->prepare('DELETE FROM produkt WHERE produkt_nr = ?');
    $stmt->execute([$id]);
    weiterleiten('index.php?meldung=geloescht');
} catch (PDOException $ex) {
    // 23000 = ON DELETE RESTRICT hat zugeschlagen:
    // Das Produkt steckt in bestellung_produkt, also in einer Bestellung.
    if ($ex->getCode() === '23000') {
        weiterleiten('index.php?meldung=bestellt');
    }
    throw $ex;
}
