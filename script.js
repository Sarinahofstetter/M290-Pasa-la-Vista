// Rückfrage vor dem Löschen
document.querySelectorAll('.loeschen-form').forEach(function (form) {
    form.addEventListener('submit', function (event) {
        if (!confirm('«' + form.dataset.name + '» wirklich löschen?')) {
            event.preventDefault(); // Abbrechen: Formular wird nicht abgeschickt
        }
    });
});

// Live-Suche: blendet Zeilen aus, die den Suchbegriff nicht enthalten
const suche = document.getElementById('suche');
if (suche) {
    suche.addEventListener('input', function () {
        const begriff = suche.value.toLowerCase();
        document.querySelectorAll('#produkttabelle tbody tr').forEach(function (zeile) {
            zeile.hidden = !zeile.textContent.toLowerCase().includes(begriff);
        });
    });
}

// Bildvorschau: zeigt das gewählte Bild sofort an, noch bevor gespeichert wird
const bildFeld = document.getElementById('bild');
const vorschau = document.getElementById('bild-vorschau');
if (bildFeld && vorschau) {
    bildFeld.addEventListener('change', function () {
        const datei = bildFeld.files[0];
        if (datei) {
            vorschau.src = URL.createObjectURL(datei);
            vorschau.hidden = false;
        }
    });
}
