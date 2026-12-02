<?php
/**
 * Empfängt das Kontaktformular von /kontakt und verschickt die Anfrage per E-Mail.
 *
 * Mit JavaScript antwortet das Skript mit JSON (Erfolgs-/Fehlermeldung erscheint im Formular),
 * ohne JavaScript leitet es auf /success bzw. zurück auf /kontakt weiter.
 *
 * Spamschutz: verstecktes Feld (Honeypot), Zeitstempel-Token, Begrenzung je Besucher,
 * Link-Begrenzung und Prüfung aller Eingaben auf dem Server. Es werden keine Anfragen gespeichert;
 * angehängte Dateien gehen nur mit der E-Mail raus.
 */
require __DIR__ . '/includes/funktionen.php';

$config   = config();
$willJson = stripos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false;

function antworten(bool $ok, int $status, bool $willJson, string $grund = ''): void
{
    header('Cache-Control: no-store');
    if ($willJson) {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => $ok, 'grund' => $grund]);
    } else {
        header('Location: ' . ($ok ? '/success' : '/kontakt?fehler=1'), true, 303);
    }
    exit;
}

function feld(string $name, int $max): string
{
    $wert = $_POST[$name] ?? '';
    if (!is_string($wert)) {
        return '';
    }
    $wert = trim(str_replace("\0", '', $wert));

    return function_exists('mb_substr') ? mb_substr($wert, 0, $max, 'UTF-8') : substr($wert, 0, $max);
}

/** Entfernt Zeilenumbrüche, damit niemand zusätzliche Mail-Header einschleusen kann. */
function einzeilig(string $text): string
{
    return trim(preg_replace('/[\r\n\t]+/', ' ', $text));
}

function kopfzeile(string $text): string
{
    return '=?UTF-8?B?' . base64_encode($text) . '?=';
}

/** Zählt Anfragen je Besucher (IP nur als Hash) und meldet, ob das Limit erreicht ist. */
function limit_erreicht(int $maxProStunde): bool
{
    $dir = storage_dir() . '/limit';
    if (!is_dir($dir) && !@mkdir($dir, 0755, true)) {
        return false;
    }
    $datei = $dir . '/' . hash_hmac('sha256', $_SERVER['REMOTE_ADDR'] ?? '', app_secret()) . '.json';
    $jetzt = time();
    $zeiten = is_file($datei) ? (json_decode((string) file_get_contents($datei), true) ?: []) : [];
    $zeiten = array_values(array_filter($zeiten, static fn ($t) => is_int($t) && $t > $jetzt - 3600));
    if (count($zeiten) >= $maxProStunde) {
        return true;
    }
    $zeiten[] = $jetzt;
    @file_put_contents($datei, json_encode($zeiten), LOCK_EX);

    if (random_int(1, 50) === 1) { // gelegentlich alte Zähler aufräumen
        foreach (glob($dir . '/*.json') ?: [] as $alt) {
            if (filemtime($alt) < $jetzt - 7200) {
                @unlink($alt);
            }
        }
    }

    return false;
}

/**
 * Liest die hochgeladenen Dateien (Feld "Anhang") und prüft Anzahl, Größe und Dateityp.
 * Der Typ wird am Inhalt erkannt, nicht am Dateinamen. Die Dateien werden nur an die E-Mail
 * angehängt und nicht auf dem Server gespeichert.
 *
 * @return array<int, array{name: string, typ: string, inhalt: string}>|null  null = unzulässiger Anhang
 */
function anhaenge_lesen(array $config): ?array
{
    $erlaubt = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'application/pdf' => 'pdf'];
    $feld = $_FILES['Anhang'] ?? null;
    if (!is_array($feld) || !is_array($feld['name'] ?? null)) {
        return [];
    }
    $liste = [];
    $gesamt = 0;
    foreach ($feld['name'] as $i => $originalName) {
        $fehler = $feld['error'][$i] ?? UPLOAD_ERR_NO_FILE;
        if ($fehler === UPLOAD_ERR_NO_FILE) {
            continue; // leeres Dateifeld
        }
        $tmp = $feld['tmp_name'][$i] ?? '';
        if ($fehler !== UPLOAD_ERR_OK || !is_uploaded_file($tmp)) {
            return null;
        }
        $groesse = (int) filesize($tmp);
        $gesamt += $groesse;
        if ($groesse === 0 || $groesse > $config['upload_max_mb'] * 1048576
            || $gesamt > $config['upload_total_mb'] * 1048576 || count($liste) >= $config['upload_max_files']) {
            return null;
        }
        $typ = (string) (new finfo(FILEINFO_MIME_TYPE))->file($tmp);
        if (!isset($erlaubt[$typ])) {
            return null;
        }
        // Dateiname ohne Sonderzeichen, Endung passend zum erkannten Typ.
        $stamm = preg_replace('/[^A-Za-z0-9_-]+/', '-', pathinfo((string) $originalName, PATHINFO_FILENAME));
        $stamm = trim(substr((string) $stamm, 0, 60), '-');
        $liste[] = [
            'name'   => ($stamm !== '' ? $stamm : 'anhang-' . (count($liste) + 1)) . '.' . $erlaubt[$typ],
            'typ'    => $typ,
            'inhalt' => (string) file_get_contents($tmp),
        ];
    }

    return $liste;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: /kontakt', true, 303);
    exit;
}

// Honeypot: echte Besucher sehen das Feld nicht. Bots bekommen eine Erfolgsmeldung, aber es wird nichts gesendet.
if (feld('website', 200) !== '') {
    antworten(true, 200, $willJson);
}

$alter = form_token_age(feld('_ts', 200));
if ($alter === null || $alter > $config['max_seconds']) {
    antworten(false, 400, $willJson, 'abgelaufen');
}
if ($alter < $config['min_seconds']) {
    antworten(false, 400, $willJson, 'zu_schnell');
}

$vorname   = einzeilig(feld('Vorname', 256));
$nachname  = einzeilig(feld('Nachname', 256));
$email     = einzeilig(feld('E-Mail', 256));
$nachricht = feld('Ihre-Nachricht', 5000);
$zustimmung = feld('Datenschutzzustimmung', 10) !== '';

if ($vorname === '' || $nachname === '' || !$zustimmung || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    antworten(false, 422, $willJson, 'eingabe');
}
if (preg_match_all('~https?://|www\.~i', $nachricht) > $config['max_links']) {
    antworten(false, 422, $willJson, 'eingabe');
}
$anhaenge = anhaenge_lesen($config);
if ($anhaenge === null) {
    antworten(false, 422, $willJson, 'anhang');
}
if (limit_erreicht($config['max_per_hour'])) {
    antworten(false, 429, $willJson, 'limit');
}

$text = "Neue Anfrage über das Kontaktformular auf speed-reinigung.de\n\n"
    . "Vorname:   $vorname\n"
    . "Nachname:  $nachname\n"
    . "E-Mail:    $email\n"
    . "Datenschutzerklärung zur Kenntnis genommen und Speicherung zugestimmt: ja\n\n"
    . "Nachricht:\n" . ($nachricht !== '' ? $nachricht : '(keine Nachricht eingegeben)') . "\n";

if ($anhaenge) {
    $text .= "\nAnhänge (" . count($anhaenge) . "):\n";
    foreach ($anhaenge as $anhang) {
        $text .= '- ' . $anhang['name'] . ' (' . number_format(strlen($anhang['inhalt']) / 1048576, 1, ',', '.') . " MB)\n";
    }
}

$header = [
    'From: ' . kopfzeile($config['mail_from_name']) . ' <' . $config['mail_from'] . '>',
    'Reply-To: ' . kopfzeile("$vorname $nachname") . ' <' . $email . '>',
    'MIME-Version: 1.0',
];
$text = str_replace(["\r\n", "\r"], "\n", $text);

if (!$anhaenge) {
    $header[] = 'Content-Type: text/plain; charset=UTF-8';
    $header[] = 'Content-Transfer-Encoding: 8bit';
    $inhalt = $text;
} else {
    // Mail mit Anhängen: Textteil und jede Datei als eigener Abschnitt.
    $grenze = 'speed-' . bin2hex(random_bytes(12));
    $header[] = 'Content-Type: multipart/mixed; boundary="' . $grenze . '"';
    $inhalt = "--$grenze\n"
        . "Content-Type: text/plain; charset=UTF-8\n"
        . "Content-Transfer-Encoding: 8bit\n\n"
        . $text . "\n";
    foreach ($anhaenge as $anhang) {
        $inhalt .= "--$grenze\n"
            . 'Content-Type: ' . $anhang['typ'] . '; name="' . $anhang['name'] . "\"\n"
            . "Content-Transfer-Encoding: base64\n"
            . 'Content-Disposition: attachment; filename="' . $anhang['name'] . "\"\n\n"
            . chunk_split(base64_encode($anhang['inhalt']), 76, "\n");
    }
    $inhalt .= "--$grenze--\n";
}

if (!empty($config['mail_dry_run'])) {
    // Nur für lokale Tests (config.local.php): Mail in eine Datei schreiben statt senden (Anhänge nur als Liste).
    file_put_contents(storage_dir() . '/testmail.txt', implode("\n", $header) . "\n\n" . $text);
    antworten(true, 200, $willJson);
}

$gesendet = @mail(
    $config['mail_to'],
    kopfzeile($config['mail_subject']),
    $inhalt,
    implode("\r\n", $header),
    '-f' . $config['mail_from']
);

if (!$gesendet) {
    error_log('Kontaktformular: mail() fehlgeschlagen'); // ohne Inhalte der Anfrage
    antworten(false, 500, $willJson, 'versand');
}

antworten(true, 200, $willJson);
