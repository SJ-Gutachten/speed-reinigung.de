<?php
/**
 * Besucherzähler ohne Cookies und ohne fremde Dienste.
 *
 * Gezählt werden Seitenaufrufe und Besucher je Tag. Ein Besucher wird über einen Kurzwert aus
 * IP-Adresse, Browserkennung, Datum und einem geheimen Schlüssel erkannt. Dieser Kurzwert lässt sich
 * nicht zurückrechnen, gilt nur für den laufenden Tag und wird am nächsten Tag gelöscht.
 * IP-Adressen werden nicht gespeichert. Dauerhaft bleiben nur Zahlen (Aufrufe, Besucher, Seiten).
 *
 * Daten: storage/statistik/JJJJ-MM.json (Zahlen je Tag) und storage/statistik/heute.json (Kurzwerte des Tages).
 */
require_once __DIR__ . '/funktionen.php';

function statistik_dir(): string
{
    $dir = storage_dir() . '/statistik';
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }

    return $dir;
}

/** Zählt den aktuellen Seitenaufruf. Fehler beim Zählen dürfen die Seite nie stören. */
function besuch_zaehlen(array $page): void
{
    try {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET' || !empty($page['nicht_zaehlen']) || http_response_code() >= 400) {
            return;
        }
        $agent = (string) ($_SERVER['HTTP_USER_AGENT'] ?? '');
        // Suchmaschinen, Vorschau-Abrufe und Überwachungsdienste sind keine Besucher.
        if ($agent === '' || preg_match('~bot|crawl|spider|slurp|preview|monitor|uptime|curl|wget|python|headless|lighthouse|facebookexternalhit~i', $agent)) {
            return;
        }
        $pfad = (string) ($page['path'] ?? '/');
        $tag = date('Y-m-d');
        $kurzwert = substr(hash_hmac('sha256', $tag . '|' . ($_SERVER['REMOTE_ADDR'] ?? '') . '|' . $agent, app_secret()), 0, 16);

        $sperre = fopen(statistik_dir() . '/sperre', 'c');
        if (!$sperre || !flock($sperre, LOCK_EX)) {
            return;
        }
        $heuteDatei = statistik_dir() . '/heute.json';
        $heute = is_file($heuteDatei) ? (json_decode((string) file_get_contents($heuteDatei), true) ?: []) : [];
        if (($heute['tag'] ?? '') !== $tag) {
            $heute = ['tag' => $tag, 'besucher' => []]; // neuer Tag: Kurzwerte von gestern verwerfen
        }
        $neu = !isset($heute['besucher'][$kurzwert]);
        $heute['besucher'][$kurzwert] = 1;

        $monatDatei = statistik_dir() . '/' . substr($tag, 0, 7) . '.json';
        $monat = is_file($monatDatei) ? (json_decode((string) file_get_contents($monatDatei), true) ?: []) : [];
        $zeile = $monat[$tag] ?? ['aufrufe' => 0, 'besucher' => 0, 'seiten' => []];
        $zeile['aufrufe']++;
        $zeile['besucher'] += $neu ? 1 : 0;
        $zeile['seiten'][$pfad] = ($zeile['seiten'][$pfad] ?? 0) + 1;
        $monat[$tag] = $zeile;

        file_put_contents($heuteDatei, json_encode($heute));
        file_put_contents($monatDatei, json_encode($monat));
        flock($sperre, LOCK_UN);
        fclose($sperre);
    } catch (Throwable $fehler) {
        // bewusst leer: lieber ein nicht gezählter Aufruf als eine Fehlerseite
    }
}

/** Zahlen der letzten Tage für die Statistikseite: [Datum => ['aufrufe', 'besucher', 'seiten']], neueste zuerst. */
function statistik_lesen(int $tage): array
{
    $ergebnis = [];
    $monate = [];
    for ($i = 0; $i < $tage; $i++) {
        $tag = date('Y-m-d', strtotime("-$i days"));
        $schluessel = substr($tag, 0, 7);
        if (!isset($monate[$schluessel])) {
            $datei = statistik_dir() . '/' . $schluessel . '.json';
            $monate[$schluessel] = is_file($datei) ? (json_decode((string) file_get_contents($datei), true) ?: []) : [];
        }
        $ergebnis[$tag] = $monate[$schluessel][$tag] ?? ['aufrufe' => 0, 'besucher' => 0, 'seiten' => []];
    }

    return $ergebnis;
}
