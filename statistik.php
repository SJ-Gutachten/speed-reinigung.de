<?php
/**
 * Besucherstatistik (nur für den Betreiber). Geschützt durch das Kennwort "statistik_kennwort"
 * aus config.local.php. Ist dort keines eingetragen, gibt es diese Seite nicht (404).
 */
require __DIR__ . '/includes/zaehler.php';

$kennwort = (string) (config()['statistik_kennwort'] ?? '');
if ($kennwort === '') {
    require __DIR__ . '/404.php';
    exit;
}

session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Strict', 'cookie_secure' => !empty($_SERVER['HTTPS'])]);
header('Cache-Control: no-store');
$fehler = false;
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (isset($_POST['abmelden'])) {
        $_SESSION = [];
        session_destroy();
        header('Location: /statistik', true, 303);
        exit;
    }
    sleep(1); // bremst das Durchprobieren von Kennwörtern
    if (hash_equals($kennwort, (string) ($_POST['kennwort'] ?? ''))) {
        session_regenerate_id(true);
        $_SESSION['statistik'] = true;
        header('Location: /statistik', true, 303);
        exit;
    }
    $fehler = true;
}
$angemeldet = !empty($_SESSION['statistik']);

$page = [
    'path'          => '/statistik',
    'title'         => 'Besucherstatistik',
    'noindex'       => true,
    'nicht_zaehlen' => true,
    'wf_page'       => '',
    'webflow_js'    => 'webflow.12358f04.f0e9ff1f5864353a.js',
];
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';

$tage = $angemeldet ? statistik_lesen(30) : [];
$summe = static function (array $tage, int $anzahl, string $feld): int {
    return array_sum(array_column(array_slice($tage, 0, $anzahl), $feld));
};
$seiten = [];
foreach ($tage as $zeile) {
    foreach ($zeile['seiten'] as $pfad => $n) {
        $seiten[$pfad] = ($seiten[$pfad] ?? 0) + $n;
    }
}
arsort($seiten);
$max = max(1, ...array_column($tage, 'besucher') ?: [1]);
?>
<main class="sp">
<section class="sp-kopf">
<div class="sp-wrap">
<p class="sp-eyebrow">Nur für den Betreiber</p>
<h1 class="sp-h1">Besucherstatistik</h1>
</div>
</section>
<section class="sp-abschnitt">
<div class="sp-wrap">
<?php if (!$angemeldet): ?>
<form method="post" action="/statistik" class="sp-form sp-anmeldung">
<label for="kennwort">Kennwort</label><input type="password" id="kennwort" name="kennwort" autocomplete="current-password" required=""/>
<?php if ($fehler): ?><p class="sp-form-fehler" style="display:block">Das Kennwort stimmt nicht.</p><?php endif; ?>
<input type="submit" class="sp-btn sp-btn-gruen" value="Anmelden"/>
</form>
<?php else: ?>
<div class="sp-kennzahlen">
<div><strong><?= $summe($tage, 1, 'besucher') ?></strong><span>Besucher heute</span></div>
<div><strong><?= $summe($tage, 7, 'besucher') ?></strong><span>Besucher in 7 Tagen</span></div>
<div><strong><?= $summe($tage, 30, 'besucher') ?></strong><span>Besucher in 30 Tagen</span></div>
<div><strong><?= $summe($tage, 30, 'aufrufe') ?></strong><span>Seitenaufrufe in 30 Tagen</span></div>
</div>
<h2 class="sp-h2 sp-links sp-stat-titel">Die letzten 30 Tage</h2>
<table class="sp-tabelle">
<thead><tr><th>Tag</th><th>Besucher</th><th>Seitenaufrufe</th><th aria-hidden="true"></th></tr></thead>
<tbody>
<?php foreach ($tage as $tag => $zeile): ?>
<tr><td><?= e(date('d.m.Y', strtotime($tag))) ?></td><td><?= (int) $zeile['besucher'] ?></td><td><?= (int) $zeile['aufrufe'] ?></td><td class="sp-balken"><span style="width:<?= (int) round($zeile['besucher'] / $max * 100) ?>%"></span></td></tr>
<?php endforeach; ?>
</tbody>
</table>
<h2 class="sp-h2 sp-links sp-stat-titel">Meistbesuchte Seiten (30 Tage)</h2>
<table class="sp-tabelle">
<thead><tr><th>Seite</th><th>Seitenaufrufe</th></tr></thead>
<tbody>
<?php foreach ($seiten as $pfad => $n): ?>
<tr><td><?= e($pfad === '/' ? 'Startseite' : $pfad) ?></td><td><?= (int) $n ?></td></tr>
<?php endforeach; ?>
<?php if (!$seiten): ?><tr><td colspan="2">Noch keine Aufrufe gezählt.</td></tr><?php endif; ?>
</tbody>
</table>
<p class="sp-fussnote">Ein Besucher wird je Tag einmal gezählt. Gezählt wird ohne Cookies; Suchmaschinen und automatische Abrufe werden nicht mitgezählt.</p>
<form method="post" action="/statistik"><input type="submit" name="abmelden" class="sp-btn sp-btn-dunkel" value="Abmelden"/></form>
<?php endif; ?>
</div>
</section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
