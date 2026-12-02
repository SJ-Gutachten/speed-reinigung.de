<?php /** Seitenkopf mit Logo, Navigation, Telefonnummer und Anfrage-Button (auf allen Seiten gleich). */ ?>
<body>
<header class="sph">
<div class="sph-innen">
<a href="/" class="sph-logo"><img src="/assets/img/logo-speed-reinigung.png" width="1546" height="573" sizes="190px" alt="Speed Gebäudereinigung München – zur Startseite" srcset="/assets/img/logo-speed-reinigung-p-500.png 500w, /assets/img/logo-speed-reinigung-p-800.png 800w, /assets/img/logo-speed-reinigung.png 1546w"/></a>
<input type="checkbox" id="sph-schalter" class="sph-schalter" aria-label="Menü öffnen oder schließen"/>
<label for="sph-schalter" class="sph-burger" aria-hidden="true"><span></span><span></span><span></span></label>
<nav class="sph-nav" aria-label="Hauptnavigation"><a <?= nav_attrs('/', 'sph-link') ?>>Start</a><a <?= nav_attrs('/leistungen', 'sph-link') ?>>Leistungen</a><a <?= nav_attrs('/galerie', 'sph-link') ?>>Galerie</a><a <?= nav_attrs('/kontakt', 'sph-link') ?>>Kontakt</a><a href="tel:+491785755641" class="sph-tel">0178 5755641</a><a href="/kontakt" class="sph-btn">Angebot anfordern</a></nav>
</div>
</header>
