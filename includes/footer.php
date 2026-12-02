<?php /** Fußbereich (Kontakt, Adresse, Rechtliches), Anruf-Leiste für Handys, Skripte und Dokumentende (auf allen Seiten gleich). */ ?>
<footer class="spf">
<div class="spf-innen">
<div class="spf-spalte spf-marke">
<img src="/assets/img/logo-speed-reinigung-p-500.png" width="500" height="185" loading="lazy" alt="Speed Gebäudereinigung"/>
<p>Gebäudereinigung in München – für Büros, Praxen, Glasflächen und Fassaden.</p>
</div>
<div class="spf-spalte">
<h2>Kontakt</h2>
<p><a href="tel:+491785755641">Telefon: 0178 5755641</a><br/><a href="mailto:info@speed-reinigung.de">info@speed-reinigung.de</a></p>
</div>
<div class="spf-spalte">
<h2>Adresse</h2>
<p>Zietenstraße 8<br/>80807 München<br/><a href="https://maps.app.goo.gl/o6hiAG5ged6Q4JpJ6" target="_blank" rel="noopener">Auf der Karte ansehen</a></p>
</div>
<div class="spf-spalte">
<h2>Seiten</h2>
<p><a <?= nav_attrs('/leistungen', 'spf-link') ?>>Leistungen</a><br/><a <?= nav_attrs('/galerie', 'spf-link') ?>>Galerie</a><br/><a <?= nav_attrs('/kontakt', 'spf-link') ?>>Kontakt</a><br/><a <?= nav_attrs('/impressum', 'spf-link') ?>>Impressum</a><br/><a <?= nav_attrs('/datenschutz', 'spf-link') ?>>Datenschutz</a></p>
</div>
</div>
<div class="spf-unten">© <?= date('Y') ?> Speed Gebäudereinigung München</div>
</footer>
<div class="sp-mobil-leiste"><a href="tel:+491785755641">Anrufen</a><a href="<?= ($page['path'] ?? '') === '/kontakt' ? '#Kontaktformular' : '/kontakt' ?>" class="sp-mobil-gruen">Angebot anfordern</a></div>
<script src="/assets/js/jquery-3.5.1.min.js" type="text/javascript"></script>
<script src="/assets/js/webflow.schunk.36b8fb49256177c8.js" type="text/javascript"></script>
<script src="/assets/js/webflow.schunk.a8ae3bd3d5845114.js" type="text/javascript"></script>
<script src="/assets/js/<?= e($page['webflow_js']) ?>" type="text/javascript"></script>


<!-- Passive Touch Listener für bessere Scroll-Performance -->
<script>
  window.addEventListener("touchstart", () => {}, { passive: true });
</script>

<!-- Fix für Lazy-Images ohne feste Größe (verhindert Layout Shift) -->
<script>
  window.addEventListener("load", () => {
    document.querySelectorAll('img[loading="lazy"]').forEach(img => {
      if (!img.hasAttribute('width')) img.setAttribute('width', img.naturalWidth || 300);
      if (!img.hasAttribute('height')) img.setAttribute('height', img.naturalHeight || 200);
    });
  });
</script>
<?php foreach ($page['scripts'] ?? [] as $src): ?><script src="<?= e(asset($src)) ?>" defer></script>
<?php endforeach; ?></body></html>
