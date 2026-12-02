<?php
$page = [
    'path'        => '/kontakt',
    'title'       => 'Kontakt Speed-Reinigung München | Zuverlässige Reinigungsfirma – Jetzt Angebot anfragen',
    'description' => 'Speed-Reinigung – Ihre professionelle Reinigungsfirma in München. Büro-, Praxis- & Privatreinigung schnell & zuverlässig. Kontaktieren Sie uns für ein kostenloses Angebot!',
    'wf_page'     => '67f66454546c06874a1e8e9b',   // Webflow-Seiten-ID, steuert die Animationen in webflow.js
    'webflow_js'  => 'webflow.39a63413.dcaaee9546da071f.js',
    'head_extra'  => <<<'HTML'
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "CleaningService",
  "name": "Speed-Reinigung",
  "image": "https://speed-reinigung.de/assets/img/speed-logo-256x256.png",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Zietenstraße 8",
    "addressLocality": "München",
    "postalCode": "80807",
    "addressCountry": "DE"
  },
  "telephone": "+491785755641",
  "email": "info@speed-reinigung.de",
  "url": "https://speed-reinigung.de/",
  "areaServed": "München"
}
</script>
HTML,
    'scripts'     => ['/assets/js/kontaktformular.js'],
];
header('Cache-Control: no-store'); // das Formular enthält ein zeitgebundenes Token
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>
<main class="sp">
<section class="sp-kopf">
<div class="sp-wrap">
<p class="sp-eyebrow">Kontakt</p>
<h1 class="sp-h1">Unverbindliches Angebot anfordern</h1>
<p class="sp-lead">Schreiben Sie uns kurz, was gereinigt werden soll – oder rufen Sie einfach an.</p>
</div>
</section>
<section class="sp-abschnitt">
<div class="sp-wrap sp-kontakt">
<div class="sp-kontakt-daten">
<h2>So erreichen Sie uns</h2>
<ul>
<li><span>Telefon</span><a href="tel:+491785755641">0178 5755641</a></li>
<li><span>E-Mail</span><a href="mailto:info@speed-reinigung.de">info@speed-reinigung.de</a></li>
<li><span>Adresse</span>Zietenstraße 8<br/>80807 München</li>
</ul>
<img src="/assets/img/speed-fahrzeug.jpg" width="1000" height="750" loading="lazy" alt="Fahrzeug der Speed Gebäudereinigung im Einsatz" class="sp-kontakt-bild"/>
<a href="https://maps.app.goo.gl/o6hiAG5ged6Q4JpJ6" target="_blank" rel="noopener" class="sp-karte-link"><img src="/assets/img/karte-standort.webp" loading="lazy" alt="Karte mit dem Standort Zietenstraße 8, 80807 München" srcset="/assets/img/karte-standort-p-500.webp 500w, /assets/img/karte-standort-p-800.webp 800w, /assets/img/karte-standort-p-1080.webp 1080w, /assets/img/karte-standort.webp 1350w" sizes="(max-width: 900px) 100vw, 480px"/></a>
</div>
<div class="sp-form">
<h2>Senden Sie uns eine Nachricht</h2>
<form id="Kontaktformular" name="wf-form-Kontaktformular" data-name="Kontaktformular" method="post" action="/kontakt-senden.php" enctype="multipart/form-data">
<?php /* Spamschutz: verstecktes Feld (muss leer bleiben) und Zeitstempel-Token, siehe kontakt-senden.php */ ?>
<div aria-hidden="true" style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden"><label for="website">Bitte dieses Feld leer lassen</label><input type="text" name="website" id="website" tabindex="-1" autocomplete="off"/></div><input type="hidden" name="_ts" value="<?= e(form_token()) ?>"/>
<div class="sp-form-zeile">
<div><label for="Vorname">Vorname</label><input maxlength="256" name="Vorname" data-name="Vorname:" type="text" id="Vorname" autocomplete="given-name" required=""/></div>
<div><label for="Nachname">Nachname</label><input maxlength="256" name="Nachname" data-name="Nachname:" type="text" id="Nachname" autocomplete="family-name" required=""/></div>
</div>
<label for="email">E-Mail</label><input maxlength="256" name="E-Mail" data-name="E Mail:" type="email" id="email" autocomplete="email" required=""/>
<label for="Ihre-Nachricht">Ihre Nachricht</label><textarea id="Ihre-Nachricht" name="Ihre-Nachricht" maxlength="5000" data-name="Ihre Nachricht:" rows="6"></textarea>
<label for="Anhang">Fotos oder Dateien <span class="sp-form-optional">(optional)</span></label><input type="file" id="Anhang" name="Anhang[]" multiple accept="image/jpeg,image/png,image/webp,application/pdf" data-max-dateien="<?= (int) config()['upload_max_files'] ?>" data-max-mb="<?= (int) config()['upload_max_mb'] ?>" data-gesamt-mb="<?= (int) config()['upload_total_mb'] ?>"/>
<p class="sp-form-hinweis">Bis zu <?= (int) config()['upload_max_files'] ?> Dateien (JPG, PNG, WebP oder PDF), je höchstens <?= (int) config()['upload_max_mb'] ?> MB, zusammen höchstens <?= (int) config()['upload_total_mb'] ?> MB.</p>
<label class="sp-form-haken"><input type="checkbox" name="Datenschutzzustimmung" id="Datenschutzzustimmung" data-name="Datenschutzzustimmung:" required=""/><span>*Ich habe die <a href="/datenschutz">Datenschutzerklärung</a> zur Kenntnis genommen.<br/>Ich stimme zu, dass meine Angaben zur Kontaktaufnahme und für Rückfragen dauerhaft gespeichert werden.</span></label>
<input type="submit" data-wait="Einen Moment bitte..." class="sp-btn sp-btn-gruen" value="Senden"/>
</form>
<div class="sp-form-ok w-form-done"><strong>Vielen Dank für Ihre Anfrage! Wir werden uns innerhalb von 24 Stunden bei Ihnen melden.</strong></div>
<div class="sp-form-fehler w-form-fail">Einige oder ein Feld ist fehlerhaft. Bitte überprüfen Sie Ihre Angaben.</div>
</div>
</div>
</section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
