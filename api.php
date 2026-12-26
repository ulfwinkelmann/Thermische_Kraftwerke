<?php
/* Lehrkraft-Login der ganzen Website. Oberfläche: ulfwinkelmann.de/verwaltung/ (Repo website, Ordner verwaltung/).
   Auch mathe/konten.php (Schülerkonten) bindet diese Datei ein und nutzt angemeldet(). Cookie tk_lk gilt deshalb für die ganze Domain.
   Dateien in daten/ (nur auf dem Server, nicht im Repo):
   - zugang.php      Name + Passwort-Hash der Lehrkraft (beim ersten Einrichten angelegt), zweiter Faktor (tf, tf_z, nc)
   - schloss.php     leer, nur Dateisperre für die Anmeldung
   - sitzungen.php   Anmeldungen (Hash des Tokens + Ablauf)
   - fehlversuche.php Bremse gegen Durchprobieren
   - bereiche.php    Passwörter für ganze Bereiche (Kraftwerke, Schaltzentrale, Photovoltaik) + Cookie-Token
   - stand.json      öffentlich lesbar, von den Seiten gelesen:
                     modus{n: gesperrt|papier|digital|beides}, erkl{n: bool}, sicht{n: bool}, digital{n: bool}, loes{n: bool},
                     ausblenden (bool: nicht sichtbare ABs ganz ausblenden statt ausgrauen)
   - loesungen.php   AES-Schlüssel der Lösungsseiten je AB (nicht das Passwort). Einmal hinterlegt über die Verwaltung:
                     Der Browser leitet die Schlüssel aus dem Lösungs-Passwort ab und schickt nur sie; der Server prüft
                     sie an erklaerungen/abN_loesungen.html. GET api.php?loesung=N liefert den Schlüssel, wenn die Lehrkraft
                     angemeldet ist oder die Lösungen des ABs freigegeben sind (stand.json → loes).
   Bereichsschutz: In den Ordner des Bereichs wird eine .htaccess geschrieben, die ohne passendes Cookie
   auf zugang.php umleitet. Zurücksetzen: daten/zugang.php per KAS/FTP löschen; Schutz aufheben: die
   .htaccess im Bereichsordner löschen. */

const DIR = __DIR__ . '/daten';
const ZUGANG = DIR . '/zugang.php';
const SITZ = DIR . '/sitzungen.php';
const STAND = DIR . '/stand.json';
const SPERRE = DIR . '/fehlversuche.php';
const BEREICHE = DIR . '/bereiche.php';
const LOES = DIR . '/loesungen.php';
const COOKIE = 'tk_lk';
const DAUER = 30 * 24 * 3600;      // Lehrkraft angemeldet bleiben: 30 Tage
const BDAUER = 365 * 24 * 3600;    // Bereichs-Cookie für die Klasse: 1 Jahr
const ABS = 13;
const MODI = ['gesperrt', 'papier', 'digital', 'beides'];
const HTMARK = '# tk-bereichsschutz';

function lade_php($f) { if (!is_file($f)) return null; $v = include $f; return is_array($v) ? $v : null; }
function schreibe_php($f, $v) { $tmp = $f . '.tmp' . bin2hex(random_bytes(4));
  file_put_contents($tmp, "<?php\nreturn " . var_export($v, true) . ";\n", LOCK_EX); rename($tmp, $f);
  if (function_exists('opcache_invalidate')) @opcache_invalidate($f, true); }
function schreibe_json($f, $v) { $tmp = $f . '.tmp' . bin2hex(random_bytes(4));
  file_put_contents($tmp, json_encode($v, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n", LOCK_EX); rename($tmp, $f); }

function verzeichnis() {
  if (!is_dir(DIR) && !@mkdir(DIR, 0755, true)) throw new RuntimeException('Der Ordner „daten“ konnte nicht angelegt werden.');
  if (!is_file(DIR . '/index.html')) @file_put_contents(DIR . '/index.html', '');
}

/* ---------- Bereiche ---------- */
function wurzel_pfad() { return rtrim(str_replace('\\', '/', dirname(dirname($_SERVER['SCRIPT_NAME']))), '/'); }  // z. B. "" bei /kraftwerke/api.php
function eigener_ordner() { return basename(__DIR__); }                                                            // "kraftwerke"
function bereich_liste() {
  return [
    'kraftwerke' => ['name' => 'Thermische Kraftwerke', 'ordner' => __DIR__, 'url' => wurzel_pfad() . '/' . eigener_ordner()],
    'schaltzentrale' => ['name' => 'Schaltzentrale', 'ordner' => dirname(__DIR__) . '/schaltzentrale', 'url' => wurzel_pfad() . '/schaltzentrale'],
    'photovoltaik' => ['name' => 'Photovoltaik', 'ordner' => dirname(__DIR__) . '/photovoltaik', 'url' => wurzel_pfad() . '/photovoltaik'],
  ];
}
function bereich_cookie_setzen($id, $token, $ablauf) {
  setcookie('tk_b_' . $id, $token, ['expires' => $ablauf, 'path' => '/', 'secure' => true, 'httponly' => true, 'samesite' => 'Lax']);
}
function htaccess_schreiben($id, $token) {
  $b = bereich_liste()[$id]; $f = $b['ordner'] . '/.htaccess';
  if (!is_dir($b['ordner'])) throw new RuntimeException('Der Ordner für „' . $b['name'] . '“ wurde auf dem Server nicht gefunden.');
  if (is_file($f) && strpos((string)@file_get_contents($f), HTMARK) !== 0)
    throw new RuntimeException('Im Ordner von „' . $b['name'] . '“ liegt schon eine eigene .htaccess. Sie wird nicht überschrieben.');
  if ($token === null) { if (is_file($f) && !@unlink($f)) throw new RuntimeException('Schutz konnte nicht entfernt werden.'); return; }
  $gate = wurzel_pfad() . '/' . eigener_ordner() . '/zugang.php';
  $frei = $id === 'kraftwerke' ? "RewriteCond %{REQUEST_URI} !/(zugang|api)\\.php$\n" : '';
  $txt = HTMARK . " – automatisch erzeugt von " . eigener_ordner() . "/api.php. Nicht von Hand ändern.\n"
    . "RewriteEngine On\nRewriteCond %{HTTPS} off\nRewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [R=301,L]\n"
    . $frei
    . "RewriteCond %{HTTP_COOKIE} !(^|;\\s*)tk_b_{$id}={$token}(;|$)\n"
    . "RewriteRule ^(.*)$ {$gate}?b={$id}&ziel=$1 [R=302,L]\n";
  if (@file_put_contents($f, $txt, LOCK_EX) === false) throw new RuntimeException('Die Datei .htaccess für „' . $b['name'] . '“ konnte nicht geschrieben werden.');
}
function alle_bereichs_cookies() {   // Lehrkraft bekommt Zugang zu allen geschützten Bereichen
  foreach (lade_php(BEREICHE) ?: [] as $id => $b) if (!empty($b['token'])) bereich_cookie_setzen($id, $b['token'], time() + BDAUER);
}

/* ---------- Anmeldung ---------- */
function cookie_setzen($wert, $ablauf) {
  $o = ['secure' => true, 'httponly' => true, 'samesite' => 'Strict'];
  setcookie(COOKIE, '', ['expires' => time() - 3600, 'path' => dirname($_SERVER['SCRIPT_NAME']) . '/'] + $o);   // altes Cookie (galt bis 26.12.2026 nur für /kraftwerke/) entfernen
  setcookie(COOKIE, $wert, ['expires' => $ablauf, 'path' => wurzel_pfad() . '/'] + $o);
}
function angemeldet() {
  $t = $_COOKIE[COOKIE] ?? '';
  if (!preg_match('/^[a-f0-9]{64}$/', $t)) return false;
  $s = lade_php(SITZ) ?: []; $h = hash('sha256', $t);
  return isset($s[$h]) && $s[$h] > time();
}
function anmelden_ok() {
  $t = bin2hex(random_bytes(32)); $s = lade_php(SITZ) ?: []; $jetzt = time();
  foreach ($s as $k => $ab) if ($ab <= $jetzt) unset($s[$k]);
  $s[hash('sha256', $t)] = $jetzt + DAUER; schreibe_php(SITZ, $s);
  cookie_setzen($t, $jetzt + DAUER); alle_bereichs_cookies();
}
/* ---------- Zweiter Faktor (seit 26.12.2026): Einmalcode aus einer Authenticator-App (TOTP, RFC 6238: SHA-1, 30 s, 6 Stellen) ----------
   Steht in zugang.php: tf = Geheimnis (Base32), tf_z = zuletzt benutzter Zeitschritt (jeder Code gilt nur einmal),
   nc = Hashes der Notfallcodes (je einmal gültig), tf_neu = [Geheimnis, Zeit] während der Einrichtung. */
const B32 = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
function b32_zufall($n) { $r = ''; for ($i = 0; $i < $n; $i++) $r .= B32[random_int(0, 31)]; return $r; }
function b32_roh($t) { $r = ''; $w = 0; $b = 0;
  foreach (str_split($t) as $c) { $w = ($w << 5) | strpos(B32, $c); $b += 5; if ($b >= 8) { $b -= 8; $r .= chr(($w >> $b) & 255); $w &= (1 << $b) - 1; } }
  return $r; }
function totp($geheim, $schritt) {
  $h = hash_hmac('sha1', pack('J', $schritt), b32_roh($geheim), true); $o = ord($h[19]) & 15;
  return str_pad((string)((unpack('N', substr($h, $o, 4))[1] & 0x7fffffff) % 1000000), 6, '0', STR_PAD_LEFT);
}
/* Passender Zeitschritt (jetzt, 30 s früher oder später) nach $nach, sonst 0 */
function totp_schritt($geheim, $code, $nach = 0) {
  $j = intdiv(time(), 30);
  for ($s = $j - 1; $s <= $j + 1; $s++) if ($s > $nach && hash_equals(totp($geheim, $s), $code)) return $s;
  return 0;
}
function zweifaktor_an() { return !empty((lade_php(ZUGANG) ?: [])['tf']); }
function notfallcodes(&$z) { $klar = []; $z['nc'] = [];
  for ($i = 0; $i < 8; $i++) { $c = b32_zufall(10); $z['nc'][] = hash('sha256', $c); $klar[] = substr($c, 0, 5) . '-' . substr($c, 5); }
  return $klar; }
/* Prüft App- oder Notfallcode und verbraucht ihn in $z */
function code_einloesen(&$z, $code) {
  $c = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $code));
  if (preg_match('/^\d{6}$/D', $c)) { $s = totp_schritt($z['tf'], $c, $z['tf_z'] ?? 0); if (!$s) return false; $z['tf_z'] = $s; return true; }
  if (strlen($c) !== 10) return false;
  $h = hash('sha256', $c);
  foreach ($z['nc'] ?? [] as $i => $n) if (hash_equals($n, $h)) { unset($z['nc'][$i]); $z['nc'] = array_values($z['nc']); return true; }
  return false;
}
function nur_diese_sitzung() {   // alle anderen Geräte abmelden
  $h = hash('sha256', $_COOKIE[COOKIE] ?? ''); $s = lade_php(SITZ) ?: []; schreibe_php(SITZ, array_intersect_key($s, [$h => 1]));
}

/* Name + Passwort und, falls eingerichtet, den zweiten Faktor prüfen. Bremse: nach 5 Fehlversuchen 10 Minuten Pause.
   Gibt den Namen zurück oder wirft (428 = Passwort stimmt, Code fehlt noch). Ein Schloss verhindert, dass
   gleichzeitige Anfragen die Bremse umgehen oder einen Code doppelt benutzen. $aendern darf den Zugang danach ändern. */
function pruefe_lehrkraft($name, $pw, $code = '', $mitcode = true, $aendern = null) {
  $schloss = fopen(DIR . '/schloss.php', 'c'); if (!$schloss || !flock($schloss, LOCK_EX)) throw new RuntimeException('Der Server ist gerade beschäftigt.', 503);
  $z = lade_php(ZUGANG);
  if (!$z) throw new RuntimeException('Der Zugang ist noch nicht eingerichtet.', 409);
  $f = (lade_php(SPERRE) ?: []) + ['n' => 0, 'bis' => 0];
  if ($f['bis'] > time()) throw new RuntimeException('Zu viele Fehlversuche. Bitte in ein paar Minuten noch einmal versuchen.', 429);
  $ok = mb_strtolower(trim($name)) === mb_strtolower($z['name']) && password_verify($pw, $z['hash']); $text = 'Name oder Passwort stimmt nicht.';
  if ($ok && $mitcode && !empty($z['tf'])) {
    if (trim($code) === '') throw new RuntimeException('Bitte den Code aus der Authenticator-App eingeben.', 428);
    $ok = code_einloesen($z, $code); $text = 'Der Code stimmt nicht oder wurde schon benutzt. Bitte den nächsten Code abwarten.';
    if ($ok) schreibe_php(ZUGANG, $z);
  }
  if ($ok) {
    if ($aendern) { $aendern($z); schreibe_php(ZUGANG, $z); }
    schreibe_php(SPERRE, ['n' => 0, 'bis' => 0] + $f); return $z['name'];
  }
  $f['n']++; if ($f['n'] >= 5) { $f['n'] = 0; $f['bis'] = time() + 600; }
  schreibe_php(SPERRE, $f); flock($schloss, LOCK_UN); sleep(1);
  throw new RuntimeException($text, 401);
}

/* ---------- Stand der Schalter ---------- */
function alte_quellen() {
  $p = strtolower(preg_replace('/#.*$/m', '', @file_get_contents(__DIR__ . '/papier.txt') ?: ''));
  $alle = preg_match('/\balle\b/', $p); preg_match_all('/\d+/', $p, $m); $nr = $m[0];
  $st = json_decode(@file_get_contents(__DIR__ . '/status.json') ?: '{}', true) ?: [];
  $si = trim(explode("\n", trim(preg_replace('/#.*$/m', '', @file_get_contents(__DIR__ . '/sichtbar.txt') ?: '')))[0] ?? '');
  $sicht = [];
  if ($si === '' || preg_match('/alle/i', $si)) { for ($n = 1; $n <= ABS; $n++) $sicht[$n] = true; }
  else { preg_match_all('/(\d+)\s*[-–]\s*(\d+)|(\d+)/u', $si, $mm, PREG_SET_ORDER);
    foreach ($mm as $x) { if (!empty($x[3])) $sicht[(int)$x[3]] = true; else for ($i = (int)$x[1]; $i <= (int)$x[2]; $i++) $sicht[$i] = true; } }
  $r = ['modus' => [], 'erkl' => [], 'sicht' => []];
  for ($n = 1; $n <= ABS; $n++) {
    $a = $st['ab'][(string)$n] ?? [];
    $papier = $alle || in_array((string)$n, $nr, true) || (($a['a'] ?? true) === 'papier');
    $r['modus'][$n] = (($a['a'] ?? true) === false) ? 'gesperrt' : ($papier ? 'papier' : 'digital');
    $r['erkl'][$n] = ($a['e'] ?? true) !== false;
    $r['sicht'][$n] = !empty($sicht[$n]);
  }
  return $r;
}
function normalisieren($s) {
  $alt = null; $r = ['modus' => [], 'erkl' => [], 'sicht' => [], 'digital' => [], 'loes' => []];
  for ($n = 1; $n <= ABS; $n++) { $k = (string)$n;
    $m = $s['modus'][$k] ?? null;
    if (!in_array($m, MODI, true)) { if (isset($s['digital'][$k])) $m = $s['digital'][$k] ? 'digital' : 'papier'; else { $alt = $alt ?? alte_quellen(); $m = $alt['modus'][$n]; } }
    if (isset($s['erkl'][$k])) $e = (bool)$s['erkl'][$k]; else { $alt = $alt ?? alte_quellen(); $e = $alt['erkl'][$n]; }
    if (isset($s['sicht'][$k])) $v = (bool)$s['sicht'][$k]; else { $alt = $alt ?? alte_quellen(); $v = $alt['sicht'][$n]; }
    $r['loes'][$k] = !empty($s['loes'][$k]) && loesung_da($n);
    $r['modus'][$k] = $m; $r['erkl'][$k] = $e; $r['sicht'][$k] = $v; $r['digital'][$k] = in_array($m, ['digital', 'beides'], true);
  }
  $r['ausblenden'] = !empty($s['ausblenden']);
  $r['stand'] = date('c'); return $r;
}
/* ---------- Lösungsseiten ---------- */
function loesung_daten($n) {     // {s, i, c} aus erklaerungen/abN_loesungen.html oder null (Platzhalterseite)
  $t = @file_get_contents(__DIR__ . '/erklaerungen/ab' . (int)$n . '_loesungen.html');
  if (!$t || !preg_match('/const D=(\{[^;}]*+\});/', $t, $m)) return null;
  $d = json_decode($m[1], true); return (is_array($d) && isset($d['s'], $d['i'], $d['c'])) ? $d : null;
}
function loesung_da($n) { static $c = []; return $c[$n] ?? ($c[$n] = loesung_daten($n) !== null); }
function schluessel_passt($n, $key) {
  $d = loesung_daten($n); if (!$d || strlen($key) !== 32) return false;
  $c = base64_decode($d['c'], true); $iv = base64_decode($d['i'], true);
  if ($c === false || $iv === false || strlen($c) < 17) return false;
  return openssl_decrypt(substr($c, 0, -16), 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, substr($c, -16)) !== false;
}

function stand_laden() { return normalisieren(json_decode(@file_get_contents(STAND) ?: '{}', true) ?: []); }
function bereiche_info() {
  $d = lade_php(BEREICHE) ?: []; $r = [];
  foreach (bereich_liste() as $id => $b) $r[] = ['id' => $id, 'name' => $b['name'], 'url' => $b['url'] . '/', 'passwort' => $d[$id]['pw'] ?? '', 'aktiv' => !empty($d[$id]['token'])];
  return $r;
}

/* ---------- Einmalige Umnummerierung (Dez. 2026): altes AB 10 -> AB 8, altes AB 8 -> AB 9, altes AB 9 -> AB 10 ----------
   Verschiebt die Schalter in stand.json und die Lösungsschlüssel in loesungen.php mit. Läuft genau einmal (Merker-Datei). */
function umnummerieren_2026_12() {
  $merk = DIR . '/umnummerierung-2026-12.txt';
  if (!is_dir(DIR) || is_file($merk)) return;
  $perm = ['8' => '10', '9' => '8', '10' => '9'];   // neu => alt
  if (is_file(STAND)) {
    $s = json_decode(@file_get_contents(STAND) ?: '{}', true) ?: [];
    foreach (['modus', 'erkl', 'sicht', 'digital', 'loes'] as $f) {
      if (!isset($s[$f]) || !is_array($s[$f])) continue;
      $alt = $s[$f];
      foreach ($perm as $neu => $vorher) { if (array_key_exists($vorher, $alt)) $s[$f][$neu] = $alt[$vorher]; else unset($s[$f][$neu]); }
    }
    schreibe_json(STAND, $s);
  }
  $k = lade_php(LOES);
  if (is_array($k)) { $alt = $k; foreach ($perm as $neu => $vorher) { if (isset($alt[$vorher])) $k[$neu] = $alt[$vorher]; else unset($k[$neu]); } schreibe_php(LOES, $k); }
  @file_put_contents($merk, date('c') . " umnummeriert: AB 10->8, 8->9, 9->10\n");
}

/* ---------- Schnittstelle (nur wenn direkt aufgerufen, nicht von zugang.php eingebunden) ---------- */
if (basename($_SERVER['SCRIPT_FILENAME']) !== basename(__FILE__)) return;
umnummerieren_2026_12();

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
function antwort($d, $code = 200) { http_response_code($code); echo json_encode($d, JSON_UNESCAPED_UNICODE); exit; }
function fehler($t, $code = 400) { antwort(['ok' => false, 'fehler' => $t], $code); }

try {
  if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['loesung'])) {   // öffentlich: Schlüssel einer freigegebenen Lösungsseite
    $n = (string)(int)$_GET['loesung']; $st = stand_laden(); $k = (lade_php(LOES) ?: [])[$n] ?? '';
    $lk = is_file(ZUGANG) && angemeldet();
    antwort((!empty($st['loes'][$n]) || $lk) && $k !== '' ? ['ok' => true, 'frei' => true, 'lehrkraft' => $lk && empty($st['loes'][$n]), 'schluessel' => $k] : ['ok' => true, 'frei' => false]);
  }
  if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $an = is_file(ZUGANG) && angemeldet();
    $r = ['ok' => true, 'eingerichtet' => is_file(ZUGANG), 'angemeldet' => $an];
    if ($an) { cookie_setzen($_COOKIE[COOKIE], (lade_php(SITZ) ?: [])[hash('sha256', $_COOKIE[COOKIE])] ?? time() + DAUER);
      $r['name'] = (lade_php(ZUGANG) ?: [])['name'] ?? ''; $r['stand'] = stand_laden(); $r['bereiche'] = bereiche_info();
      $z = lade_php(ZUGANG) ?: []; $r['zweifaktor'] = !empty($z['tf']); $r['notfallcodes'] = count($z['nc'] ?? []);
      $r['loes_da'] = []; $r['loes_key'] = []; $ks = lade_php(LOES) ?: [];
      for ($n = 1; $n <= ABS; $n++) if (loesung_da($n)) { $r['loes_da'][] = $n;
        if (!empty($ks[(string)$n]) && schluessel_passt($n, base64_decode($ks[(string)$n]))) $r['loes_key'][] = $n; } }
    antwort($r);
  }
  if ($_SERVER['REQUEST_METHOD'] !== 'POST') fehler('Nicht erlaubt.', 405);
  if (($_SERVER['HTTP_X_TK'] ?? '') !== '1') fehler('Ungültige Anfrage.', 403);   // nur eigene Seite (JSON + Kopfzeile)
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
    if (!is_file(STAND)) schreibe_json(STAND, stand_laden());
    anmelden_ok();
    antwort(['ok' => true, 'name' => $name]);
  }
  if ($aktion === 'anmelden') {
    $name = pruefe_lehrkraft((string)($in['name'] ?? ''), (string)($in['passwort'] ?? ''), (string)($in['code'] ?? ''), !angemeldet());   // schon angemeldet: Passwort genügt
    anmelden_ok(); antwort(['ok' => true, 'name' => $name]);
  }
  if ($aktion === 'abmelden') {
    $s = lade_php(SITZ) ?: []; unset($s[hash('sha256', $_COOKIE[COOKIE] ?? '')]); schreibe_php(SITZ, $s);
    cookie_setzen('', time() - 3600); antwort(['ok' => true]);
  }
  if (!angemeldet()) fehler('Bitte neu anmelden.', 401);

  if ($aktion === 'speichern') {
    $alt = stand_laden(); $neu = ['modus' => [], 'erkl' => [], 'sicht' => [], 'loes' => $alt['loes'],
      'ausblenden' => isset($in['ausblenden']) ? (bool)$in['ausblenden'] : !empty($alt['ausblenden'])];
    for ($n = 1; $n <= ABS; $n++) { $k = (string)$n;
      $m = $in['modus'][$k] ?? $alt['modus'][$k]; $neu['modus'][$k] = in_array($m, MODI, true) ? $m : $alt['modus'][$k];
      $neu['erkl'][$k] = isset($in['erkl'][$k]) ? (bool)$in['erkl'][$k] : $alt['erkl'][$k];
      $neu['sicht'][$k] = isset($in['sicht'][$k]) ? (bool)$in['sicht'][$k] : $alt['sicht'][$k];
    }
    $s = normalisieren($neu); schreibe_json(STAND, $s); antwort(['ok' => true, 'stand' => $s]);
  }
  if ($aktion === 'loesung') {
    $n = (int)($in['nr'] ?? 0); if ($n < 1 || $n > ABS) fehler('Unbekanntes AB.');
    if (!loesung_da($n)) fehler('Für AB ' . $n . ' gibt es noch keine Lösungsseite.');
    $k = (string)$n; $keys = lade_php(LOES) ?: []; $s = json_decode(@file_get_contents(STAND) ?: '{}', true) ?: [];
    if (!empty($in['frei'])) {
      $key = isset($in['schluessel']) && $in['schluessel'] !== null ? base64_decode((string)$in['schluessel'], true) : base64_decode($keys[$k] ?? '', true);
      if ($key === false || !schluessel_passt($n, $key)) fehler('Für AB ' . $n . ' ist noch kein passendes Lösungs-Passwort hinterlegt.');
      $keys[$k] = base64_encode($key); $s['loes'][$k] = true;
    } else { $s['loes'][$k] = false; }
    schreibe_php(LOES, $keys); $s = normalisieren($s); schreibe_json(STAND, $s);
    antwort(['ok' => true, 'stand' => $s]);
  }
  if ($aktion === 'schluessel') {      // Schlüssel aller Lösungsseiten einmal hinterlegen
    $keys = lade_php(LOES) ?: []; $ok = []; $falsch = [];
    foreach ((array)($in['schluessel'] ?? []) as $n => $b) { $n = (int)$n; $key = base64_decode((string)$b, true);
      if ($n >= 1 && $n <= ABS && $key !== false && schluessel_passt($n, $key)) { $keys[(string)$n] = base64_encode($key); $ok[] = $n; } else $falsch[] = $n; }
    if (!$ok) fehler('Das Lösungs-Passwort passt nicht.');
    schreibe_php(LOES, $keys); antwort(['ok' => true, 'gespeichert' => $ok, 'falsch' => $falsch]);
  }
  if ($aktion === 'bereich') {
    $id = (string)($in['bereich'] ?? ''); if (!isset(bereich_liste()[$id])) fehler('Unbekannter Bereich.');
    $pw = trim((string)($in['passwort'] ?? '')); $d = lade_php(BEREICHE) ?: [];
    if ($pw === '') { htaccess_schreiben($id, null); unset($d[$id]); schreibe_php(BEREICHE, $d); antwort(['ok' => true, 'bereiche' => bereiche_info()]); }
    if (mb_strlen($pw) < 4 || mb_strlen($pw) > 60) fehler('Das Bereichs-Passwort muss 4 bis 60 Zeichen haben.');
    $token = bin2hex(random_bytes(20));               // neues Passwort → alte Freischaltungen der Klasse verfallen
    htaccess_schreiben($id, $token);
    $d[$id] = ['pw' => $pw, 'token' => $token]; schreibe_php(BEREICHE, $d);
    bereich_cookie_setzen($id, $token, time() + BDAUER);   // Lehrkraft selbst bleibt drin
    antwort(['ok' => true, 'bereiche' => bereiche_info()]);
  }
  /* Zweiter Faktor. Einrichten: zf_start (Passwort) → Geheimnis, zf_an (Code) → aktiv + Notfallcodes. zf_codes und zf_aus brauchen Passwort + Code. */
  if (in_array($aktion, ['zf_start', 'zf_an', 'zf_codes', 'zf_aus'], true)) {
    $z = lade_php(ZUGANG) ?: []; $an = !empty($z['tf']); $pw = (string)($in['passwort'] ?? ''); $code = (string)($in['code'] ?? ''); $klar = [];
    if ($an !== in_array($aktion, ['zf_codes', 'zf_aus'], true)) fehler($an ? 'Der zweite Faktor ist schon eingeschaltet.' : 'Der zweite Faktor ist nicht eingeschaltet.', 409);
    if ($aktion === 'zf_start') {
      $g = b32_zufall(32);
      pruefe_lehrkraft($z['name'], $pw, '', false, function (&$z) use ($g) { $z['tf_neu'] = [$g, time()]; });
      antwort(['ok' => true, 'geheim' => $g, 'name' => $z['name']]);
    }
    if ($aktion === 'zf_an') {
      if (empty($z['tf_neu']) || $z['tf_neu'][1] < time() - 1800) fehler('Die Einrichtung ist abgelaufen. Bitte neu beginnen.', 409);
      $s = totp_schritt($z['tf_neu'][0], preg_replace('/\D/', '', $code)); if (!$s) fehler('Der Code stimmt nicht. Bitte den aktuellen Code aus der App eingeben.');
      $z['tf'] = $z['tf_neu'][0]; $z['tf_z'] = $s; unset($z['tf_neu']); $klar = notfallcodes($z); schreibe_php(ZUGANG, $z);
      nur_diese_sitzung(); antwort(['ok' => true, 'codes' => $klar]);
    }
    if ($aktion === 'zf_codes') {
      pruefe_lehrkraft($z['name'], $pw, $code, true, function (&$z) use (&$klar) { $klar = notfallcodes($z); });
      antwort(['ok' => true, 'codes' => $klar]);
    }
    pruefe_lehrkraft($z['name'], $pw, $code, true, function (&$z) { unset($z['tf'], $z['tf_z'], $z['nc'], $z['tf_neu']); });
    antwort(['ok' => true]);
  }
  fehler('Unbekannte Aktion.');
} catch (RuntimeException $e) {
  fehler($e->getMessage(), $e->getCode() >= 400 ? $e->getCode() : 500);
}
