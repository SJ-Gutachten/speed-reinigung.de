<?php
$page = [
    'path'        => '/galerie',
    'title'       => 'Galerie Speed-Reinigung München | Professionelle Reinigungsarbeiten & Ergebnisse',
    'description' => 'Entdecken Sie die beeindruckenden Vorher-Nachher-Bilder unserer Reinigungsprofis in München. Speed-Reinigung zeigt Ihnen professionelle Sauberkeit bei Büro-, Wohn- & Bauendreinigung. Jetzt ansehen!',
    'wf_page'     => '67f66454546c06874a1e8e99',   // Webflow-Seiten-ID, steuert die Animationen in webflow.js
    'webflow_js'  => 'webflow.4fc03f2d.a87a8a1a6fe75fee.js',
];
// Bilder der Galerie in Anzeigereihenfolge (Dateien unter /assets/img, jeweils mit -p-500 und -p-800).
$bilder = ['galerie-55', 'galerie-56', 'galerie-57', 'galerie-58', 'galerie-59', 'galerie-60', 'galerie-61', 'galerie-42', 'galerie-43', 'galerie-44', 'galerie-45', 'galerie-46', 'galerie-47', 'galerie-48', 'galerie-49', 'galerie-50', 'galerie-51', 'galerie-52', 'galerie-53', 'galerie-54', 'galerie-21', 'galerie-22', 'galerie-23', 'galerie-24', 'galerie-25', 'galerie-26', 'galerie-27', 'galerie-28', 'galerie-29', 'galerie-30', 'galerie-31', 'galerie-32', 'galerie-33', 'galerie-34', 'galerie-35', 'galerie-36', 'galerie-37', 'galerie-38', 'galerie-39', 'galerie-40', 'galerie-41', 'galerie-01', 'galerie-02', 'galerie-03', 'galerie-05', 'galerie-04', 'galerie-06', 'galerie-09', 'galerie-11', 'galerie-12', 'galerie-08', 'galerie-13', 'galerie-webseite'];
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>
<main class="sp">
<section class="sp-kopf">
<div class="sp-wrap">
<p class="sp-eyebrow">Galerie</p>
<h1 class="sp-h1">Einblicke in unsere Arbeit</h1>
<p class="sp-lead">Bilder von unseren Einsätzen in München. Ein Klick vergrößert das Bild.</p>
</div>
</section>
<section class="sp-abschnitt">
<div class="sp-wrap">
<div class="sp-galerie">
<?php foreach ($bilder as $nr => $name): $datei = '/assets/img/' . $name . '.jpg'; ?>
<a href="#" class="sp-galerie-bild w-inline-block w-lightbox"><img src="<?= e($datei) ?>" loading="lazy" width="1080" height="1080" sizes="(max-width: 600px) 50vw, (max-width: 900px) 33vw, 280px" srcset="/assets/img/<?= e($name) ?>-p-500.jpg 500w, /assets/img/<?= e($name) ?>-p-800.jpg 800w, <?= e($datei) ?> 1080w" alt="Reinigungsarbeit der Speed Gebäudereinigung, Bild <?= $nr + 1 ?>"/>
<script type="application/json" class="w-json"><?= json_encode(['items' => [['_id' => 'galerie-' . ($nr + 1), 'origFileName' => $name . '.jpg', 'fileName' => $name . '.jpg', 'height' => 1080, 'width' => 1080, 'url' => $datei, 'type' => 'image']], 'group' => 'Galerie'], JSON_UNESCAPED_SLASHES) ?></script></a>
<?php endforeach; ?>
</div>
</div>
</section>
<section class="sp-cta">
<div class="sp-wrap sp-cta-grid">
<div>
<h2 class="sp-h2 sp-links sp-weiss">So sauber soll es bei Ihnen auch sein?</h2>
<p>Fordern Sie ein unverbindliches Angebot für Ihr Objekt an.</p>
</div>
<div class="sp-buttons"><a href="/kontakt" class="sp-btn sp-btn-gruen">Angebot anfordern</a><a href="tel:+491785755641" class="sp-btn sp-btn-rand">0178 5755641</a></div>
</div>
</section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
