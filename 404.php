<?php
http_response_code(404);
$page = [
    'path'        => '/404',
    'title'       => 'Seite nicht gefunden',
    'wf_page'     => '',
    'webflow_js'  => 'webflow.12358f04.f0e9ff1f5864353a.js',
    'noindex'     => true,
];
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>
<main class="sp">
<section class="sp-kopf sp-meldung">
<div class="sp-wrap">
<p class="sp-eyebrow">Seite nicht gefunden</p>
<h1 class="sp-h1">Diese Seite wurde nicht gefunden.</h1>
<p class="sp-lead">Die Adresse gibt es nicht oder nicht mehr.</p>
<div class="sp-buttons"><a href="/" class="sp-btn sp-btn-gruen">Zur Startseite</a></div>
</div>
</section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
