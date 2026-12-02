<?php
$page = [
    'path'        => '/success',
    'title'       => 'Vielen Dank für Ihre Nachricht',
    'noindex'     => true,
    'wf_page'     => '67f66454546c06874a1e8e9d',   // Webflow-Seiten-ID, steuert die Animationen in webflow.js
    'webflow_js'  => 'webflow.12358f04.f0e9ff1f5864353a.js',
];
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>
<main class="sp">
<section class="sp-kopf sp-meldung">
<div class="sp-wrap">
<p class="sp-eyebrow">Kontakt</p>
<h1 class="sp-h1">Vielen Dank für Ihre Nachricht!</h1>
<p class="sp-lead">Wir werden Ihr Anliegen innerhalb von 24 Stunden bearbeiten.</p>
<div class="sp-buttons"><a href="/" class="sp-btn sp-btn-gruen">Zur Startseite</a></div>
</div>
</section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
