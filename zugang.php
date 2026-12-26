<?php
/* Passwortabfrage für geschützte Bereiche (Kraftwerke, Schaltzentrale, Photovoltaik).
   Die .htaccess im Bereichsordner leitet ohne passendes Cookie hierher (?b=bereich&ziel=pfad). */
require __DIR__ . '/api.php';   // Funktionen und Konstanten, ohne die JSON-Schnittstelle auszuführen
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');

$liste = bereich_liste();
$id = (string)($_GET['b'] ?? $_POST['b'] ?? 'kraftwerke'); if (!isset($liste[$id])) $id = 'kraftwerke';
$ziel = (string)($_GET['ziel'] ?? $_POST['ziel'] ?? '');
$ziel = ltrim(str_replace(['\\', "\0"], '', $ziel), '/');
if (preg_match('#(^|/)\.\.(/|$)|^[a-z]+:|//#i', $ziel)) $ziel = '';          // nur Pfade innerhalb des Bereichs
$weiter = $liste[$id]['url'] . '/' . $ziel;
$d = lade_php(BEREICHE) ?: [];
$fehler = ''; $lehrkraft = isset($_GET['lehrkraft']) || isset($_POST['name']);

if (empty($d[$id]['token'])) { header('Location: ' . $weiter, true, 302); exit; }   // Bereich ist nicht (mehr) geschützt

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    verzeichnis();
    if ($lehrkraft) {
      pruefe_lehrkraft((string)($_POST['name'] ?? ''), (string)($_POST['passwort'] ?? ''), (string)($_POST['code'] ?? ''));
      anmelden_ok();                                              // setzt auch alle Bereichs-Cookies
      header('Location: ' . $weiter, true, 303); exit;
    }
    $f = lade_php(SPERRE) ?: ['n' => 0, 'bis' => 0];
    $k = 'b_' . $id; $fb = $f[$k] ?? ['n' => 0, 'bis' => 0];
    if ($fb['bis'] > time()) throw new RuntimeException('Zu viele Fehlversuche. Bitte in ein paar Minuten noch einmal versuchen.');
    if (hash_equals(mb_strtolower($d[$id]['pw']), mb_strtolower(trim((string)($_POST['passwort'] ?? ''))))) {
      unset($f[$k]); schreibe_php(SPERRE, $f);
      bereich_cookie_setzen($id, $d[$id]['token'], time() + BDAUER);
      header('Location: ' . $weiter, true, 303); exit;
    }
    $fb['n']++; if ($fb['n'] >= 10) $fb = ['n' => 0, 'bis' => time() + 300];
    $f[$k] = $fb; schreibe_php(SPERRE, $f); sleep(1);
    throw new RuntimeException('Das Passwort stimmt nicht.');
  } catch (RuntimeException $e) { $fehler = $e->getMessage(); }
}
$h = fn($s) => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
$selbst = $h(basename(__FILE__) . '?b=' . rawurlencode($id) . '&ziel=' . rawurlencode($ziel));
?><!DOCTYPE html>
<html lang="de"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex">
<title><?= $h($liste[$id]['name']) ?> – Zugang</title>
<style>
body{margin:0;font:16px/1.5 "Source Sans 3","Segoe UI",system-ui,sans-serif;color:#1d2430;background:#f6f8fb;display:flex;min-height:100vh;align-items:center;justify-content:center;padding:16px;box-sizing:border-box}
.bx{background:#fff;border:1px solid #d5dde7;border-radius:12px;padding:24px 26px;max-width:400px;width:100%;box-shadow:0 6px 24px rgba(0,0,0,.06)}
h1{margin:0 0 4px;font-size:22px}p{margin:0 0 14px;color:#5b6675}
label{display:block;font-weight:600;font-size:14px;margin:12px 0 4px}
input{width:100%;box-sizing:border-box;padding:10px 12px;border:1px solid #c5cfdb;border-radius:7px;font:inherit}
button{margin-top:16px;width:100%;padding:10px;border:none;border-radius:7px;background:#1d2430;color:#fff;font:inherit;font-weight:700;cursor:pointer}
.err{margin-top:12px;padding:8px 10px;border-radius:7px;background:#fbeeec;color:#b03a2e;font-size:14px}
.lk{display:block;margin-top:16px;text-align:center;font-size:13px;color:#8a95a5}
</style></head><body><div class="bx">
<div style="font-size:30px">🔒</div>
<h1><?= $h($liste[$id]['name']) ?></h1>
<?php if ($lehrkraft): ?>
<p>Anmeldung für die Lehrkraft.</p>
<form method="post" action="<?= $selbst ?>&amp;lehrkraft">
<label for="n">Name</label><input id="n" name="name" autocomplete="username" required autofocus>
<label for="p">Passwort</label><input id="p" name="passwort" type="password" autocomplete="current-password" required>
<?php if (zweifaktor_an()): ?><label for="c">Code aus der App (oder Notfallcode)</label><input id="c" name="code" autocomplete="one-time-code" maxlength="12" required><?php endif; ?>
<button>Anmelden</button>
<?php if ($fehler): ?><div class="err"><?= $h($fehler) ?></div><?php endif; ?>
</form>
<a class="lk" href="<?= $selbst ?>">← Passwort der Klasse eingeben</a>
<?php else: ?>
<p>Bitte geben Sie das Passwort ein, das Sie von Ihrer Lehrkraft bekommen haben.</p>
<form method="post" action="<?= $selbst ?>">
<label for="p">Passwort</label><input id="p" name="passwort" type="password" autocomplete="off" required autofocus>
<button>Weiter</button>
<?php if ($fehler): ?><div class="err"><?= $h($fehler) ?></div><?php endif; ?>
</form>
<a class="lk" href="<?= $selbst ?>&amp;lehrkraft">Lehrkraft</a>
<?php endif; ?>
<p style="margin:14px 0 0;text-align:center;font-size:13px"><a href="../impressum/" style="color:inherit">Impressum</a> · <a href="../datenschutz/" style="color:inherit">Datenschutz</a></p>
</div></body></html>
