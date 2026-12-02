<?php
/* Lehrkraft-Login für ulfwinkelmann.de/kraftwerke/
   - Zugang (Name + Passwort-Hash) liegt in daten/zugang.php (wird beim ersten Einrichten angelegt, nicht im Repo)
   - Anmeldungen liegen in daten/sitzungen.php (Hash des Tokens + Ablauf)
   - Die Schalter liegen öffentlich lesbar in daten/stand.json (die Seiten lesen sie direkt)
   Zurücksetzen: daten/zugang.php per FTP/KAS löschen, dann kann der Zugang neu eingerichtet werden. */

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

const DIR = __DIR__ . '/daten';
const ZUGANG = DIR . '/zugang.php';
const SITZ = DIR . '/sitzungen.php';
const STAND = DIR . '/stand.json';
const SPERRE = DIR . '/fehlversuche.php';
const COOKIE = 'tk_lk';
const DAUER = 30 * 24 * 3600;   // angemeldet bleiben: 30 Tage
const ABS = 13;

function antwort($d, $code = 200) { http_response_code($code); echo json_encode($d, JSON_UNESCAPED_UNICODE); exit; }
function fehler($t, $code = 400) { antwort(['ok' => false, 'fehler' => $t], $code); }

function lade_php($f) { if (!is_file($f)) return null; $v = include $f; return is_array($v) ? $v : null; }
function schreibe_php($f, $v) { $tmp = $f . '.tmp' . bin2hex(random_bytes(4));
  file_put_contents($tmp, "<?php\nreturn " . var_export($v, true) . ";\n", LOCK_EX); rename($tmp, $f);
  if (function_exists('opcache_invalidate')) @opcache_invalidate($f, true); }
function schreibe_json($f, $v) { $tmp = $f . '.tmp' . bin2hex(random_bytes(4));
  file_put_contents($tmp, json_encode($v, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n", LOCK_EX); rename($tmp, $f); }

function verzeichnis() {
  if (!is_dir(DIR)) { if (!@mkdir(DIR, 0755, true)) fehler('Der Ordner „daten“ konnte nicht angelegt werden.', 500); }
  if (!is_file(DIR . '/index.html')) @file_put_contents(DIR . '/index.html', '');
}

function cookie_setzen($wert, $ablauf) {
  setcookie(COOKIE, $wert, ['expires' => $ablauf, 'path' => dirname($_SERVER['SCRIPT_NAME']) . '/',
    'secure' => true, 'httponly' => true, 'samesite' => 'Strict']);
}

function angemeldet() {
  $t = $_COOKIE[COOKIE] ?? '';
  if (!preg_match('/^[a-f0-9]{64}$/', $t)) return false;
  $s = lade_php(SITZ) ?: [];
  $h = hash('sha256', $t);
  return isset($s[$h]) && $s[$h] > time();
}

function anmelden_ok() {
  $t = bin2hex(random_bytes(32));
  $s = lade_php(SITZ) ?: [];
  $jetzt = time();
  foreach ($s as $k => $ab) if ($ab <= $jetzt) unset($s[$k]);   // abgelaufene aufräumen
  $s[hash('sha256', $t)] = $jetzt + DAUER;
  schreibe_php(SITZ, $s);
  cookie_setzen($t, $jetzt + DAUER);
}

/* Startwerte aus dem bisherigen Papier-Modus übernehmen (papier.txt + status.json) */
function startstand() {
  $p = strtolower(preg_replace('/#.*$/m', '', @file_get_contents(__DIR__ . '/papier.txt') ?: ''));
  $alle = preg_match('/\balle\b/', $p); preg_match_all('/\d+/', $p, $m); $nr = $m[0];
  $st = json_decode(@file_get_contents(__DIR__ . '/status.json') ?: '{}', true) ?: [];
  $d = [];
  for ($n = 1; $n <= ABS; $n++) {
    $papier = $alle || in_array((string)$n, $nr, true) || (($st['ab'][(string)$n]['a'] ?? true) === 'papier');
    $d[(string)$n] = !$papier;
  }
  return ['digital' => $d, 'stand' => date('c')];
}

$methode = $_SERVER['REQUEST_METHOD'];
if ($methode === 'GET') {
  antwort(['ok' => true, 'eingerichtet' => is_file(ZUGANG), 'angemeldet' => is_file(ZUGANG) && angemeldet(),
           'name' => angemeldet() ? ((lade_php(ZUGANG) ?: [])['name'] ?? '') : '']);
}
if ($methode !== 'POST') fehler('Nicht erlaubt.', 405);
// Schutz gegen Formular-Angriffe von fremden Seiten: nur JSON-Anfragen mit eigenem Kopfzeilenfeld
if (($_SERVER['HTTP_X_TK'] ?? '') !== '1') fehler('Ungültige Anfrage.', 403);
$in = json_decode(file_get_contents('php://input'), true);
if (!is_array($in)) fehler('Ungültige Anfrage.');
$aktion = $in['aktion'] ?? '';

verzeichnis();

if ($aktion === 'einrichten') {
  if (is_file(ZUGANG)) fehler('Der Zugang ist schon eingerichtet.', 409);
  $name = trim((string)($in['name'] ?? '')); $pw = (string)($in['passwort'] ?? '');
  if ($name === '' || mb_strlen($name) > 60) fehler('Bitte einen Namen eingeben.');
  if (mb_strlen($pw) < 8) fehler('Das Passwort muss mindestens 8 Zeichen haben.');
  schreibe_php(ZUGANG, ['name' => $name, 'hash' => password_hash($pw, PASSWORD_DEFAULT)]);
  if (!is_file(STAND)) schreibe_json(STAND, startstand());
  anmelden_ok();
  antwort(['ok' => true, 'name' => $name]);
}

if ($aktion === 'anmelden') {
  $z = lade_php(ZUGANG);
  if (!$z) fehler('Der Zugang ist noch nicht eingerichtet.', 409);
  // einfache Bremse gegen Durchprobieren: nach 5 Fehlversuchen 10 Minuten Pause
  $f = lade_php(SPERRE) ?: ['n' => 0, 'bis' => 0];
  if ($f['bis'] > time()) fehler('Zu viele Fehlversuche. Bitte in ein paar Minuten noch einmal versuchen.', 429);
  $name = trim((string)($in['name'] ?? '')); $pw = (string)($in['passwort'] ?? '');
  if (mb_strtolower($name) === mb_strtolower($z['name']) && password_verify($pw, $z['hash'])) {
    schreibe_php(SPERRE, ['n' => 0, 'bis' => 0]);
    anmelden_ok();
    antwort(['ok' => true, 'name' => $z['name']]);
  }
  $f['n']++; if ($f['n'] >= 5) { $f = ['n' => 0, 'bis' => time() + 600]; }
  schreibe_php(SPERRE, $f);
  sleep(1);
  fehler('Name oder Passwort stimmt nicht.', 401);
}

if ($aktion === 'abmelden') {
  $t = $_COOKIE[COOKIE] ?? '';
  $s = lade_php(SITZ) ?: []; unset($s[hash('sha256', $t)]); schreibe_php(SITZ, $s);
  cookie_setzen('', time() - 3600);
  antwort(['ok' => true]);
}

if ($aktion === 'speichern') {
  if (!angemeldet()) fehler('Bitte neu anmelden.', 401);
  $d = $in['digital'] ?? null;
  if (!is_array($d)) fehler('Ungültige Daten.');
  $neu = [];
  for ($n = 1; $n <= ABS; $n++) $neu[(string)$n] = !empty($d[(string)$n]);
  $stand = ['digital' => $neu, 'stand' => date('c')];
  schreibe_json(STAND, $stand);
  antwort(['ok' => true, 'stand' => $stand]);
}

fehler('Unbekannte Aktion.');
