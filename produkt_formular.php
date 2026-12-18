<?php
// Das Formular für ein Produkt. Wird von produkt_neu.php UND produkt_bearbeiten.php benutzt,
// damit wir es nur einmal schreiben müssen.
// Erwartet: $produkt (Werte), $auswahl (Dropdown-Listen), $fehler (Liste), $knopf_text
?>

<?php if ($fehler): ?>
    <div class="meldung fehler">
        <p>Bitte korrigieren:</p>
        <ul>
            <?php foreach ($fehler as $f): ?>
                <li><?= e($f) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<!-- enctype="multipart/form-data" ist nötig, damit Dateien mitgeschickt werden -->
<form method="post" class="formular" enctype="multipart/form-data">
    <label for="produktname">Produktname *</label>
    <input type="text" id="produktname" name="produktname" maxlength="100" required value="<?= e($produkt['produktname']) ?>">

    <label for="beschreibung">Beschreibung</label>
    <textarea id="beschreibung" name="beschreibung" maxlength="255" rows="3"><?= e($produkt['beschreibung']) ?></textarea>

    <label for="preis_chf">Preis in CHF *</label>
    <input type="number" id="preis_chf" name="preis_chf" min="0" max="9999.99" step="0.05" required value="<?= e($produkt['preis_chf']) ?>">

    <label for="packungsgroesse">Packungsgrösse *</label>
    <input type="text" id="packungsgroesse" name="packungsgroesse" maxlength="20" required placeholder="z.B. 500 g" value="<?= e($produkt['packungsgroesse']) ?>">

    <label for="produktstatus">Status *</label>
    <select id="produktstatus" name="produktstatus" required>
        <?php foreach (STATUS_WERTE as $s): ?>
            <option value="<?= e($s) ?>" <?= $produkt['produktstatus'] === $s ? 'selected' : '' ?>><?= e($s) ?></option>
        <?php endforeach; ?>
    </select>

    <label for="kategorie_nr">Kategorie *</label>
    <select id="kategorie_nr" name="kategorie_nr" required>
        <option value="">Bitte wählen</option>
        <?php foreach ($auswahl['kategorien'] as $k): ?>
            <option value="<?= e($k['kategorie_nr']) ?>" <?= (int) $produkt['kategorie_nr'] === (int) $k['kategorie_nr'] ? 'selected' : '' ?>><?= e($k['bezeichnung']) ?></option>
        <?php endforeach; ?>
    </select>

    <label for="anlass_nr">Anlass</label>
    <select id="anlass_nr" name="anlass_nr">
        <option value="">kein Anlass</option>
        <?php foreach ($auswahl['anlaesse'] as $a): ?>
            <option value="<?= e($a['anlass_nr']) ?>" <?= $produkt['anlass_nr'] !== null && (int) $produkt['anlass_nr'] === (int) $a['anlass_nr'] ? 'selected' : '' ?>><?= e($a['anlassname']) ?></option>
        <?php endforeach; ?>
    </select>

    <label for="lieferanten_id">Lieferant *</label>
    <select id="lieferanten_id" name="lieferanten_id" required>
        <option value="">Bitte wählen</option>
        <?php foreach ($auswahl['lieferanten'] as $l): ?>
            <option value="<?= e($l['lieferanten_id']) ?>" <?= (int) $produkt['lieferanten_id'] === (int) $l['lieferanten_id'] ? 'selected' : '' ?>><?= e($l['firmenname']) ?></option>
        <?php endforeach; ?>
    </select>

    <label for="bild">Produktbild</label>
    <?php if (!empty($produkt['bild_pfad'])): ?>
        <img id="bild-vorschau" class="vorschau" src="<?= e($produkt['bild_pfad']) ?>" alt="Aktuelles Produktbild">
    <?php else: ?>
        <!-- leere Vorschau, wird per JavaScript gefüllt, sobald ein Bild gewählt ist -->
        <img id="bild-vorschau" class="vorschau" src="data:," alt="Vorschau Produktbild" hidden>
    <?php endif; ?>
    <input type="file" id="bild" name="bild" accept="image/jpeg,image/png,image/webp,image/gif">
    <small>JPG, PNG, WEBP oder GIF, max. 2 MB.<?= empty($produkt['bild_pfad']) ? '' : ' Leer lassen, um das aktuelle Bild zu behalten.' ?></small>

    <div class="formular-knoepfe">
        <button type="submit" class="knopf"><?= e($knopf_text) ?></button>
        <a href="index.php">Abbrechen</a>
    </div>
</form>
