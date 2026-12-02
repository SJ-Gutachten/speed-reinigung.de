/**
 * Kontaktformular: sendet die Eingaben (und angehängte Dateien) an /kontakt-senden.php und zeigt danach
 * die Erfolgs- oder Fehlermeldung direkt im Formular an (wie zuvor bei Webflow).
 * Ohne JavaScript funktioniert das Formular weiterhin über eine normale Weiterleitung.
 */
(function () {
  var form = document.getElementById('Kontaktformular');
  if (!form || !window.fetch || !window.FormData) return;

  var wrap = form.parentNode;
  var done = wrap.querySelector('.w-form-done');
  var fail = wrap.querySelector('.w-form-fail');
  var button = form.querySelector('input[type="submit"]');
  var dateien = form.querySelector('input[type="file"]');
  var label = button.value;
  var standardFehler = fail.textContent;
  var erlaubt = ['image/jpeg', 'image/png', 'image/webp', 'application/pdf'];

  function zeigeFehler(text) {
    fail.textContent = text || standardFehler;
    fail.style.display = 'block';
  }

  /** Prüft die gewählten Dateien schon im Browser; der Server prüft danach noch einmal. */
  function anhangFehler() {
    if (!dateien || !dateien.files || !dateien.files.length) return '';
    var maxDateien = parseInt(dateien.getAttribute('data-max-dateien'), 10) || 5;
    var maxMb = parseInt(dateien.getAttribute('data-max-mb'), 10) || 8;
    var gesamtMb = parseInt(dateien.getAttribute('data-gesamt-mb'), 10) || 15;
    var summe = 0;
    if (dateien.files.length > maxDateien) return 'Bitte höchstens ' + maxDateien + ' Dateien anhängen.';
    for (var i = 0; i < dateien.files.length; i++) {
      var datei = dateien.files[i];
      summe += datei.size;
      if (erlaubt.indexOf(datei.type) === -1) return '„' + datei.name + '“ kann nicht angehängt werden. Möglich sind JPG, PNG, WebP und PDF.';
      if (datei.size > maxMb * 1048576) return '„' + datei.name + '“ ist größer als ' + maxMb + ' MB.';
    }
    if (summe > gesamtMb * 1048576) return 'Die Dateien sind zusammen größer als ' + gesamtMb + ' MB.';
    return '';
  }

  if (/[?&]fehler=1/.test(window.location.search)) zeigeFehler();
  if (dateien) {
    dateien.addEventListener('change', function () {
      var fehler = anhangFehler();
      if (fehler) zeigeFehler(fehler); else fail.style.display = 'none';
    });
  }

  form.addEventListener('submit', function (event) {
    event.preventDefault();
    var fehler = anhangFehler();
    if (fehler) { zeigeFehler(fehler); return; }

    button.value = button.getAttribute('data-wait') || label;
    button.disabled = true;
    fail.style.display = 'none';

    fetch(form.action, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' } })
      .then(function (response) {
        return response.json().then(function (data) {
          if (!response.ok || !data.ok) throw new Error(data.grund || 'fehler');
        });
      })
      .then(function () {
        form.style.display = 'none';
        done.style.display = 'block';
      })
      .catch(function (error) {
        zeigeFehler(error && error.message === 'anhang'
          ? 'Mindestens eine Datei konnte nicht angenommen werden. Möglich sind JPG, PNG, WebP und PDF in der angegebenen Größe.'
          : '');
        button.value = label;
        button.disabled = false;
      });
  });
})();
