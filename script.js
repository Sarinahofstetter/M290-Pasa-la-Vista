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
