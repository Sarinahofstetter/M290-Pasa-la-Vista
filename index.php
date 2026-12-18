<?php
// Startseite: zeigt alle Produkte mit Kategorie, Anlass und Lieferant (JOIN).

require __DIR__ . '/db.php';
require __DIR__ . '/funktionen.php';

$pdo = db();
<<<<<<< HEAD


=======
>>>>>>> dc74a5bcde6554841d1f28cf9ab57bc720bbae92
$sql = "SELECT p.produkt_nr, p.produktname, p.preis_chf, p.packungsgroesse,
               p.produktstatus, p.bild_pfad,
               k.bezeichnung AS kategorie,
               a.anlassname  AS anlass,
               l.firmenname  AS lieferant
        FROM produkt p
        JOIN kategorie k      ON p.kategorie_nr   = k.kategorie_nr
        JOIN lieferant l      ON p.lieferanten_id = l.lieferanten_id
        LEFT JOIN anlass a    ON p.anlass_nr      = a.anlass_nr
        ORDER BY p.produkt_nr";
$produkte = $pdo->query($sql)->fetchAll();

// Meldungen nach dem Hinzufügen, Ändern oder Löschen
$meldungen = [
    'neu'       => ['ok', 'Das Produkt wurde hinzugefügt.'],
    'geaendert' => ['ok', 'Das Produkt wurde gespeichert.'],
    'geloescht' => ['ok', 'Das Produkt wurde gelöscht.'],
    'bestellt'  => ['fehler', 'Dieses Produkt wurde schon bestellt und kann darum nicht gelöscht werden.'],
];
$meldung = $meldungen[$_GET['meldung'] ?? ''] ?? null;

seiten_kopf('Unsere Pasta');
?>

<?php if ($meldung): ?>
    <p class="meldung <?= e($meldung[0]) ?>"><?= e($meldung[1]) ?></p>
<?php endif; ?>

<div class="werkzeuge">
    <a class="knopf" href="produkt_neu.php">+ Neues Produkt</a>
    <label for="suche">Suchen</label>
    <input type="search" id="suche" placeholder="z.B. Penne">
</div>

<p><?= count($produkte) ?> Produkte</p>

<table id="produkttabelle">
    <thead>
        <tr>
            <th scope="col">Bild</th>
            <th scope="col">Nr</th>
            <th scope="col">Produkt</th>
            <th scope="col">Kategorie</th>
            <th scope="col">Anlass</th>
            <th scope="col">Lieferant</th>
            <th scope="col">Packung</th>
            <th scope="col">Preis</th>
            <th scope="col">Status</th>
            <th scope="col">Aktionen</th>
        </tr>
    </thead>
    <tbody>
<<<<<<< HEAD
        <?php foreach ($produkte as $p): ?>
            <tr>
                <td>
                    <?php if ($p['bild_pfad']): ?>
                        <img src="<?= e($p['bild_pfad']) ?>" alt="<?= e($p['produktname']) ?>" width="60" height="60">
                    <?php else: ?>
                        <span class="kein-bild">kein Bild</span>
                    <?php endif; ?>
                </td>
                <td><?= e($p['produkt_nr']) ?></td>
                <td><?= e($p['produktname']) ?></td>
                <td><?= e($p['kategorie']) ?></td>
                <td><?= e($p['anlass'] ?? '-') ?></td>
                <td><?= e($p['lieferant']) ?></td>
                <td><?= e($p['packungsgroesse']) ?></td>
                <td class="zahl">CHF <?= e(number_format((float) $p['preis_chf'], 2, '.', "'")) ?></td>
                <td><?= e($p['produktstatus']) ?></td>
                <td class="aktionen">
                    <a href="produkt_bearbeiten.php?id=<?= e($p['produkt_nr']) ?>">Bearbeiten</a>
                    <!-- Löschen immer per POST, nie per Link (GET), damit niemand aus Versehen etwas löscht -->
                    <form method="post" action="produkt_loeschen.php" class="loeschen-form" data-name="<?= e($p['produktname']) ?>">
                        <input type="hidden" name="id" value="<?= e($p['produkt_nr']) ?>">
                        <button type="submit">Löschen</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
=======
    <?php foreach ($produkte as $p): ?>
        <tr>
            <td>
                <?php if ($p['bild_pfad']): ?>
                    <img src="<?= e($p['bild_pfad']) ?>" alt="<?= e($p['produktname']) ?>" width="60" height="60">
                <?php else: ?>
                    <span class="kein-bild">kein Bild</span>
                <?php endif; ?>
            </td>
            <td><?= e($p['produkt_nr']) ?></td>
            <td><?= e($p['produktname']) ?></td>
            <td><?= e($p['kategorie']) ?></td>
            <td><?= e($p['anlass'] ?? '-') ?></td>
            <td><?= e($p['lieferant']) ?></td>
            <td><?= e($p['packungsgroesse']) ?></td>
            <td class="zahl">CHF <?= e(number_format((float) $p['preis_chf'], 2, '.', "'")) ?></td>
            <td><?= e($p['produktstatus']) ?></td>
            <td class="aktionen">
                <a href="produkt_bearbeiten.php?id=<?= e($p['produkt_nr']) ?>">Bearbeiten</a>
                <!-- Löschen immer per POST, nie per Link (GET), damit niemand aus Versehen etwas löscht -->
                <form method="post" action="produkt_loeschen.php" class="loeschen-form" data-name="<?= e($p['produktname']) ?>">
                    <input type="hidden" name="id" value="<?= e($p['produkt_nr']) ?>">
                    <button type="submit">Löschen</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
>>>>>>> dc74a5bcde6554841d1f28cf9ab57bc720bbae92
    </tbody>
</table>

<?php seiten_fuss(); ?>