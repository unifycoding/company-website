<?php
/**
 * Unify Coding — shop signage generator.
 *
 * Edit the $config below, then run:   ./build.sh
 * It writes the board HTML to src/, then renders print files (PDF + 100 DPI PNG) to print/
 * and small previews to preview/.
 *
 * Layout scale: 1 inch on the real board = 10 CSS px in the HTML.
 */

// Only runnable from the terminal (./build.sh) — never via the web server.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

error_reporting(E_ALL & ~E_DEPRECATED);
require __DIR__ . '/../classified/vendor/autoload.php';

use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

// ---------------------------------------------------------------------------
// Content — edit here
// ---------------------------------------------------------------------------
$config = [
    'website'  => 'unifycoding.com',
    'academy'  => 'academy.unifycoding.com',
    'email'    => 'unifycoding@gmail.com',
    'phone'    => '+91 90343 27894',   // shown on boards 1–4
    'gst'      => '06EFIPK5991B1ZB',   // GSTIN — shown on the shop board and hoarding
    'address'  => 'First Floor, 2326/7, Jogiwara, Old Town, Ambala, Haryana 134003',
    'services' => ['Web Development', 'Mobile Apps', 'UI/UX Design', 'eCommerce', 'Software & APIs', 'QA & Testing', 'DevOps & Cloud', 'MVP & Prototyping'],
    // Printed boards only carry details that stay true. Anything that changes (stats, Job Success,
    // course names, batch timings, open roles) lives on the website / academy site instead.
    'highlights' => [['10+', 'Years experience'], ['1 team', 'Design to launch'], ['8', 'Core services'], ['Global', 'Clients worldwide']],
    // Industrial training for students with clear basics (checked at an interview), not a beginners' course.
    'academyPoints' => ['For graduates & final-year students', 'Interview first: clear basics needed', 'Only 4 students per batch', 'Real projects, deployed live', 'Certificate on completion'],
    // The two packages, by length only (prices change; they're on the flyers and the academy site).
    'academyPackages' => [['6 weeks', 'Summer & winter training'], ['6 months', 'Final-semester training']],
    // Batch timings are deliberately NOT printed (they change) — boards point to the academy website instead.
];

// Years of experience — worked out at build time from the career start (same as the website),
// so a rebuild always prints the current figure. As a "+" figure it stays true after printing.
$careerStart = '2015-11-01';
$config['highlights'][0][0] = (new DateTime($careerStart))->diff(new DateTime('today'))->y . '+';

// Keep the "services" highlight in sync with the services list.
$config['highlights'][2][0] = (string) count($config['services']);

// Board sizes in inches (width x height).
$boards = [
    '1-shop-board-12x3ft'        => [144, 36],
    '2-hoarding-flex-8x4ft'      => [96, 48],
    '3-academy-standee-2.5x6ft'  => [30, 72],
    '4-agency-standee-2.5x6ft'   => [30, 72],
    '5-hiring-aframe-2x3ft'      => [24, 36],
    '6-projecting-sign-2x2ft'    => [24, 24],   // double-sided hanging sign — print the same artwork on both faces
];

// ---------------------------------------------------------------------------
// Helpers
// ---------------------------------------------------------------------------
function h($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

function qr($data) {
    $writer = new Writer(new ImageRenderer(new RendererStyle(400, 0), new SvgImageBackEnd()));
    $svg = $writer->writeString($data);
    return preg_replace('/^<\?xml[^>]*>\s*/', '', $svg);
}

function contactLine($c, $sep = ' &nbsp;·&nbsp; ') {
    $parts = [h($c['website']), h($c['email'])];
    if ($c['phone'] !== '') array_unshift($parts, '☎ ' . h($c['phone']));
    return implode($sep, $parts);
}

$assets = '../../assets';
$logoDark  = "$assets/images/logo.svg";
$logoLight = "$assets/images/logo-light.svg";

// "UC" monogram pulled from the logo (the two letters + the bars above/below), drawn in currentColor.
function monogram($logoFile) {
    $svg = file_get_contents($logoFile);
    preg_match_all('/<path[^>]*\sd="([^"]+)"/', $svg, $m);
    $paths = array_filter($m[1], function ($d) {
        preg_match('/^m\s*([0-9.]+)/i', $d, $x);
        return isset($x[1]) && (float) $x[1] < 210;   // UC initial sits at x < 210 in the logo
    });
    $out = '';
    foreach ($paths as $d) $out .= '<path d="' . $d . '"/>';
    return '<svg viewBox="0 0 207 172" fill="currentColor" xmlns="http://www.w3.org/2000/svg" style="display:block;height:100%;width:auto;">' . $out . '</svg>';
}
$ucMark = monogram(__DIR__ . '/../assets/images/logo-light.svg');

$qrAcademy = qr('https://' . $config['academy']);
$qrWebsite = qr('https://' . $config['website']);
$qrHiring  = qr('https://' . $config['website'] . '/#careers');

$baseCss = <<<CSS
@font-face { font-family: 'Jaapokki'; src: url('$assets/font/jaapokki-regular.woff') format('woff'); }
@font-face { font-family: 'Roboto'; font-weight: 300; src: url('$assets/font/roboto/Roboto-Light.woff2') format('woff2'); }
@font-face { font-family: 'Roboto'; font-weight: 400; src: url('$assets/font/roboto/Roboto-Regular.woff2') format('woff2'); }
@font-face { font-family: 'Roboto'; font-weight: 500; src: url('$assets/font/roboto/Roboto-Medium.woff2') format('woff2'); }
@font-face { font-family: 'Roboto'; font-weight: 700; src: url('$assets/font/roboto/Roboto-Bold.woff2') format('woff2'); }
:root { --ink:#0e0e10; --ink2:#3c3d44; --bg:#f6f5f1; --line:#e2e0d9; --muted:#6d6f78; --accent:#ff4d2e; --peach:#ffe3d8; --peach2:#ffc6b3; --dmuted:#a3a4ad; }
* { box-sizing: border-box; margin: 0; padding: 0; }
html, body { width: var(--w); height: var(--h); overflow: hidden; }
body { font-family: 'Roboto', Arial, sans-serif; color: var(--ink); -webkit-print-color-adjust: exact; print-color-adjust: exact; }
@media print { body { zoom: 9.6; } }   /* 10px layout-inch -> 96px print-inch */
.display { font-family: 'Jaapokki', Arial, sans-serif; font-weight: 400; text-transform: uppercase; line-height: .95; letter-spacing: .01em; }
.accent { color: var(--accent); }
.outline { color: transparent; -webkit-text-stroke: currentColor; }
.board { position: relative; width: var(--w); height: var(--h); overflow: hidden; }
.grid-bg { position: absolute; inset: 0; background-image: linear-gradient(to right, rgba(14,14,16,.05) 1px, transparent 1px), linear-gradient(to bottom, rgba(14,14,16,.05) 1px, transparent 1px); }
.eyebrow { display: inline-flex; align-items: center; gap: .6em; font-weight: 700; letter-spacing: .16em; text-transform: uppercase; }
.eyebrow::before { content: ''; width: 2.2em; height: .16em; background: var(--accent); }
.qr { background: #fff; display: block; }
.qr svg { display: block; width: 100%; height: 100%; }
.qr svg rect[fill="#ffffff"], .qr svg rect[fill="#fff"] { fill: #fff; }
.chip { display: inline-block; border-radius: 999px; }
CSS;

// ---------------------------------------------------------------------------
// Boards
// ---------------------------------------------------------------------------
$html = [];

// 1) Shop board / fascia — 12 x 3 ft
$html['1-shop-board-12x3ft'] = <<<HTML
<div class="board" style="background:var(--ink);color:#fff;display:grid;grid-template-columns:1fr 470px;">
  <div style="padding:46px 60px;display:flex;flex-direction:column;justify-content:center;gap:26px;position:relative;">
    <div class="grid-bg" style="background-image:linear-gradient(to right, rgba(255,255,255,.05) 1px, transparent 1px),linear-gradient(to bottom, rgba(255,255,255,.05) 1px, transparent 1px);background-size:40px 40px;"></div>
    <img src="$logoLight" alt="Unify Coding" style="height:112px;width:auto;align-self:flex-start;position:relative;">
    <div style="position:relative;font-size:22px;font-weight:500;letter-spacing:.1em;white-space:nowrap;text-transform:uppercase;color:#f3f2ee;">
      Web &amp; Mobile Apps <span class="accent">✦</span> UI/UX Design <span class="accent">✦</span> Software Development
    </div>
    <div style="position:relative;font-size:24px;color:var(--dmuted);letter-spacing:.02em;">CONTACT_LINE</div>
    <div style="position:relative;font-size:16px;font-weight:700;color:#b9bac2;letter-spacing:.12em;margin-top:-14px;">GSTIN: GST_NUMBER</div>
  </div>
  <div style="background:var(--accent);padding:40px 44px;display:flex;flex-direction:column;justify-content:center;gap:14px;position:relative;overflow:hidden;">
    <div style="position:absolute;right:-90px;top:-90px;width:260px;height:260px;border-radius:50%;border:40px solid rgba(255,255,255,.14);"></div>
    <div style="font-size:18px;font-weight:700;letter-spacing:.2em;color:rgba(255,255,255,.9);">UNIFY ACADEMY</div>
    <div class="display" style="font-size:60px;">Learn<br>to code</div>
    <div style="font-size:22px;font-weight:500;">PHP &nbsp;·&nbsp; JavaScript &nbsp;·&nbsp; Python</div>
    <div style="font-size:17px;color:rgba(255,255,255,.92);line-height:1.5;">Flexible batch timings<br><b style="font-size:19px;">{$config['academy']}</b></div>
  </div>
</div>
HTML;

// 2) Hoarding / flex — 8 x 4 ft
$services = implode('', array_map(fn($s) => '<span class="chip" style="padding:5px 11px;border:1.5px solid var(--ink);font-size:12.5px;font-weight:500;">' . h($s) . '</span>', $config['services']));
$stats = implode('', array_map(fn($s) => '<div style="padding:10px 14px 0;border-left:1px solid var(--line);"><div class="display" style="font-size:26px;white-space:nowrap;">' . h($s[0]) . '</div><div style="font-size:13px;color:var(--muted);margin-top:4px;">' . h($s[1]) . '</div></div>', $config['highlights']));
$courses = implode('', array_map(fn($c) => '<li style="padding:4px 0;border-bottom:1px solid rgba(255,255,255,.14);"><span class="accent">✔</span>&nbsp; ' . h($c) . '</li>', array_slice($config['academyPoints'], 0, 4)));
$html['2-hoarding-flex-8x4ft'] = <<<HTML
<div class="board" style="background:var(--bg);display:grid;grid-template-rows:1fr 66px;">
  <div class="grid-bg" style="background-size:32px 32px;"></div>
  <div style="position:relative;display:grid;grid-template-columns:1fr 330px;gap:30px;padding:28px 36px 22px;min-height:0;">
    <div style="display:flex;flex-direction:column;">
      <img src="$logoDark" alt="Unify Coding" style="height:34px;width:auto;align-self:flex-start;">
      <div class="display" style="font-size:45px;margin-top:20px;white-space:nowrap;">We build websites<br>&amp; apps that <span class="accent">grow</span><br>your business</div>
      <div style="display:flex;flex-wrap:wrap;gap:6px;margin-top:16px;">$services</div>
      <div style="display:grid;grid-template-columns:repeat(4,1fr);margin-top:auto;border-top:2px solid var(--ink);">$stats</div>
    </div>
    <div style="background:var(--ink);color:#fff;border-radius:18px;padding:20px 22px 18px;display:flex;flex-direction:column;">
      <div class="eyebrow" style="font-size:11px;color:var(--dmuted);">Unify Academy</div>
      <div class="display" style="font-size:36px;margin-top:10px;">Learn<br>to <span class="accent">code</span></div>
      <div style="font-size:13px;color:var(--dmuted);margin-top:8px;line-height:1.4;"><b style="color:#fff;">6-week &amp; 6-month industrial training</b> in PHP, JavaScript or Python.</div>
      <ul style="list-style:none;margin-top:10px;font-size:13px;font-weight:500;">$courses</ul>
      <div style="display:flex;gap:14px;align-items:center;margin-top:auto;padding-top:14px;">
        <div class="qr" style="width:84px;height:84px;padding:6px;border-radius:8px;flex:none;">$qrAcademy</div>
        <div style="font-size:13px;line-height:1.45;"><div style="font-weight:700;font-size:16px;color:var(--accent);">Scan to apply</div>{$config['academy']}<br><span style="color:var(--dmuted);">Flexible batch timings</span></div>
      </div>
    </div>
  </div>
  <div style="position:relative;background:var(--ink);color:#f3f2ee;display:flex;align-items:center;justify-content:space-between;padding:0 36px;font-size:16px;">
    <div style="line-height:1.35;">📍 {$config['address']}<div style="color:#c9cad1;font-size:12.5px;font-weight:700;letter-spacing:.1em;padding-left:22px;">GSTIN: GST_NUMBER</div></div>
    <div style="text-align:right;line-height:1.35;"><div style="font-size:19px;font-weight:700;">PHONE_ONLY</div><div style="color:var(--dmuted);font-size:14px;">{$config['website']} &nbsp;·&nbsp; {$config['email']}</div></div>
  </div>
</div>
HTML;

// 3) Academy standee — 2.5 x 6 ft
$courseRows = implode('', array_map(fn($c) => '<li style="display:flex;gap:8px;align-items:center;padding:6px 0;border-bottom:1px solid var(--peach2);"><span class="accent" style="font-weight:700;">✔</span><span>' . h($c) . '</span></li>', $config['academyPoints']));
$standeePackages = implode('', array_map(fn($p) => '<div style="display:flex;justify-content:space-between;gap:8px;padding:3px 0;border-bottom:1px solid var(--peach);"><b>' . h($p[0]) . '</b><span style="color:var(--ink2);">' . h($p[1]) . '</span></div>', $config['academyPackages']));
$html['3-academy-standee-2.5x6ft'] = <<<HTML
<div class="board" style="background:var(--peach);padding:24px 22px 18px;display:flex;flex-direction:column;">
  <div style="position:absolute;right:-70px;top:90px;width:190px;height:190px;border-radius:50%;border:28px solid rgba(255,77,46,.1);"></div>
  <img src="$logoDark" alt="Unify Coding" style="height:19px;width:auto;align-self:flex-start;position:relative;">
  <div class="eyebrow" style="font-size:9.5px;color:#b5361f;margin-top:22px;position:relative;">Unify Academy</div>
  <div class="display" style="font-size:54px;margin-top:10px;position:relative;">Learn<br>to <span class="accent">code</span></div>
  <div style="font-size:14px;color:var(--ink2);margin-top:12px;line-height:1.4;position:relative;"><b style="color:var(--ink);">Industrial training.</b> Become a job-ready developer in <b>PHP</b>, <b>JavaScript</b> or <b>Python</b>.</div>
  <ul style="list-style:none;margin-top:16px;font-size:13.5px;font-weight:500;border-top:1px solid var(--peach2);position:relative;">$courseRows</ul>
  <div style="margin-top:14px;background:#fff;border:1px solid var(--peach2);border-radius:10px;padding:9px 11px;font-size:12.5px;line-height:1.5;position:relative;">
    <div style="font-size:9.5px;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:var(--muted);margin-bottom:3px;">Two programs</div>
    $standeePackages
    <div style="margin-top:5px;font-size:11.5px;"><b style="color:#b5361f;">Free first session</b> on Saturdays</div>
  </div>
  <div style="margin-top:auto;background:var(--accent);color:#fff;border-radius:14px;padding:13px;display:flex;gap:12px;align-items:center;position:relative;">
    <div class="qr" style="width:78px;height:78px;padding:5px;border-radius:8px;flex:none;">$qrAcademy</div>
    <div><div class="display" style="font-size:24px;">Enrol now</div><div style="font-size:11px;margin-top:5px;line-height:1.4;">Scan to apply<br><b>{$config['academy']}</b></div></div>
  </div>
  <div style="font-size:9.5px;color:var(--ink2);margin-top:8px;line-height:1.4;text-align:center;position:relative;">📍 ADDRESS_TWO_LINES<br>PHONE_OR_EMAIL</div>
</div>
HTML;

// 4) Agency standee — 2.5 x 6 ft
$serviceRows = implode('', array_map(fn($i, $s) => '<li style="display:flex;gap:6px;align-items:baseline;padding:7px 0;border-bottom:1px solid #2c2c33;"><span style="font-size:9px;color:var(--accent);font-weight:700;">' . sprintf('%02d', $i + 1) . '</span><span>' . h($s) . '</span></li>', array_keys($config['services']), $config['services']));
$statTiles = implode('', array_map(fn($s) => '<div style="border:1px solid #2c2c33;border-radius:10px;padding:9px 11px;"><div class="display" style="font-size:21px;white-space:nowrap;">' . h($s[0]) . '</div><div style="font-size:10.5px;color:var(--dmuted);margin-top:3px;">' . h($s[1]) . '</div></div>', $config['highlights']));
$html['4-agency-standee-2.5x6ft'] = <<<HTML
<div class="board" style="background:var(--ink);color:#f3f2ee;padding:24px 22px 18px;display:flex;flex-direction:column;">
  <div class="grid-bg" style="background-image:linear-gradient(to right, rgba(255,255,255,.04) 1px, transparent 1px),linear-gradient(to bottom, rgba(255,255,255,.04) 1px, transparent 1px);background-size:30px 30px;"></div>
  <img src="$logoLight" alt="Unify Coding" style="height:19px;width:auto;align-self:flex-start;position:relative;">
  <div class="eyebrow" style="font-size:9.5px;color:var(--dmuted);margin-top:22px;position:relative;">Web · Mobile · Design</div>
  <div class="display" style="font-size:46px;margin-top:10px;position:relative;">Got an<br>idea?<br><span class="accent">We build<br>it.</span></div>
  <ul style="list-style:none;margin-top:18px;font-size:12px;font-weight:500;border-top:1px solid #2c2c33;display:grid;grid-template-columns:1fr 1fr;column-gap:12px;position:relative;">$serviceRows</ul>
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:7px;margin-top:16px;position:relative;">$statTiles</div>
  <div style="margin-top:auto;background:#fff;color:var(--ink);border-radius:14px;padding:12px;display:flex;gap:12px;align-items:center;position:relative;">
    <div class="qr" style="width:76px;height:76px;flex:none;">$qrWebsite</div>
    <div><div class="display" style="font-size:19px;">Start a project</div><div style="font-size:11px;margin-top:5px;line-height:1.45;">Scan to see our work<br><b>{$config['website']}</b></div></div>
  </div>
  <div style="font-size:10.5px;color:var(--dmuted);margin-top:10px;text-align:center;line-height:1.45;position:relative;">PHONE_OR_EMAIL</div>
</div>
HTML;

// 5) Hiring A-frame — 2 x 3 ft
$roleCards = '<div style="background:#fff;border:1.5px solid var(--line);border-radius:10px;padding:10px 12px;"><div style="display:flex;align-items:center;gap:7px;font-size:15px;font-weight:700;"><span style="width:8px;height:8px;border-radius:50%;background:#1fbf6a;box-shadow:0 0 0 3px rgba(31,191,106,.2);flex:none;"></span>Talented developers</div><div style="font-size:11.5px;color:var(--ink2);margin-top:4px;line-height:1.45;padding-left:15px;">See current openings at<br><b>' . h($config['website']) . '/#careers</b></div></div>';
$html['5-hiring-aframe-2x3ft'] = <<<HTML
<div class="board" style="background:var(--bg);padding:18px 18px 16px;display:flex;flex-direction:column;">
  <div class="grid-bg" style="background-size:24px 24px;"></div>
  <img src="$logoDark" alt="Unify Coding" style="height:15px;width:auto;align-self:flex-start;position:relative;">
  <div class="display" style="font-size:46px;margin-top:14px;position:relative;">We're<br><span class="accent">hiring</span></div>
  <div style="display:grid;gap:6px;margin-top:12px;position:relative;">$roleCards</div>
  <div style="margin-top:auto;background:var(--ink);color:#fff;border-radius:12px;padding:10px;display:flex;gap:10px;align-items:center;position:relative;">
    <div class="qr" style="width:56px;height:56px;padding:4px;border-radius:6px;flex:none;">$qrHiring</div>
    <div style="min-width:0;"><div style="font-size:11px;font-weight:700;">Scan for current openings</div><div style="font-size:9.5px;color:var(--dmuted);margin-top:4px;">or email your CV to</div><div style="font-size:10.5px;font-weight:700;margin-top:1px;white-space:nowrap;">{$config['email']}</div></div>
  </div>
</div>
HTML;

// 6) Projecting / hanging sign — 2 x 2 ft, double-sided
$html['6-projecting-sign-2x2ft'] = <<<HTML
<div class="board" style="background:var(--ink);color:#fff;display:flex;align-items:center;justify-content:center;">
  <div style="position:absolute;inset:12px;border:1.5px solid rgba(255,255,255,.28);border-radius:6px;"></div>
  <div style="position:absolute;inset:17px;border:1px solid rgba(255,255,255,.12);border-radius:4px;"></div>
  <div style="position:relative;display:flex;flex-direction:column;align-items:center;text-align:center;margin-top:2px;">
    <div style="height:62px;color:#fff;">$ucMark</div>
    <div class="display" style="font-size:22px;margin-top:15px;letter-spacing:.05em;white-space:nowrap;">Unify Coding</div>
    <div style="width:34px;height:3px;background:var(--accent);margin-top:11px;"></div>
    <div style="font-size:10.5px;font-weight:500;letter-spacing:.24em;text-transform:uppercase;margin-top:11px;color:#e8e7e3;">Web · Apps · Design</div>
    <div style="margin-top:15px;background:var(--accent);color:#fff;border-radius:999px;padding:5px 14px;font-size:10px;font-weight:700;letter-spacing:.18em;text-transform:uppercase;">Coding Academy</div>
    <div style="margin-top:10px;font-size:10px;font-weight:700;letter-spacing:.2em;text-transform:uppercase;color:#fff;">↑ First floor</div>
  </div>
</div>
HTML;

// ---------------------------------------------------------------------------
// Write files
// ---------------------------------------------------------------------------
@mkdir(__DIR__ . '/src', 0755, true);
$phoneOrEmail = $config['phone'] !== '' ? '☎ ' . h($config['phone']) . ' &nbsp;·&nbsp; ' . h($config['email']) : h($config['email']);
$manifest = [];
foreach ($boards as $name => [$wIn, $hIn]) {
    $w = $wIn * 10; $hgt = $hIn * 10;
    $phoneOnly = $config['phone'] !== '' ? '☎ ' . h($config['phone']) : '';
    // Address split into two lines before the town name (for narrow boards).
    $addrTwo = preg_replace('/,\s*(?=Ambala)/', ',<br>', h($config['address']), 1);
    $body = str_replace(['CONTACT_LINE', 'PHONE_OR_EMAIL', 'GST_NUMBER', 'PHONE_ONLY', 'ADDRESS_TWO_LINES'], [contactLine($config), $phoneOrEmail, h($config['gst']), $phoneOnly, $addrTwo], $html[$name]);
    $page = "<!doctype html>\n<html lang=\"en\"><head><meta charset=\"utf-8\"><title>" . h($name) . "</title>\n"
        . "<style>\n:root { --w: {$w}px; --h: {$hgt}px; }\n@page { size: {$wIn}in {$hIn}in; margin: 0; }\n$baseCss\n</style></head>\n"
        . "<body>\n$body\n</body></html>\n";
    file_put_contents(__DIR__ . "/src/$name.html", $page);
    $manifest[] = "$name $w $hgt";
}
file_put_contents(__DIR__ . '/src/manifest.txt', implode("\n", $manifest) . "\n");

// ---------------------------------------------------------------------------
// Door branding — acrylic mirror letters (laser-cut) on an aluminium door
// ---------------------------------------------------------------------------
$door = [
    'door_w_mm'      => 900,    // door width
    'door_h_mm'      => 2100,   // door height
    'logo_w_mm'      => 600,    // full logo cut width
    'mono_w_mm'      => 300,    // "UC" monogram cut width
    'logo_center_mm' => 1500,   // height of logo centre from the floor (eye level)
];

function logoPaths($file, $maxX = null) {
    $svg = file_get_contents($file);
    preg_match_all('/<path([^>]*)\sd="([^"]+)"/', $svg, $m, PREG_SET_ORDER);
    $out = '';
    foreach ($m as $pm) {
        preg_match('/^m\s*([0-9.]+)/i', $pm[2], $x);
        if ($maxX !== null && (!isset($x[1]) || (float) $x[1] >= $maxX)) continue;
        $rule = strpos($pm[1], 'evenodd') !== false ? ' fill-rule="evenodd"' : '';
        $out .= '<path' . $rule . ' d="' . $pm[2] . '"/>';
    }
    return $out;
}
$logoFile = __DIR__ . '/../assets/images/logo.svg';
$cuts = [
    'logo-600mm'     => ['paths' => logoPaths($logoFile),      'vb' => [1148, 172], 'w' => $door['logo_w_mm']],
    'monogram-300mm' => ['paths' => logoPaths($logoFile, 210), 'vb' => [207, 172],  'w' => $door['mono_w_mm']],
];

@mkdir(__DIR__ . '/door/cut-files', 0755, true);
@mkdir(__DIR__ . '/door/src', 0755, true);
$doorManifest = [];
foreach ($cuts as $key => $c) {
    $wmm = $c['w'];
    $hmm = round($wmm * $c['vb'][1] / $c['vb'][0], 1);
    $cut = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
        . "<!-- Unify Coding — acrylic mirror cut file. Real size {$wmm} x {$hmm} mm. Cut along the outlines of the black shapes. -->\n"
        . "<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"{$wmm}mm\" height=\"{$hmm}mm\" viewBox=\"0 0 {$c['vb'][0]} {$c['vb'][1]}\" fill=\"#000000\">"
        . $c['paths'] . "</svg>\n";
    file_put_contents(__DIR__ . "/door/cut-files/$key.svg", $cut);
    // PDF wrapper (real size, vector) — rendered by build.sh
    $pageW = $wmm + 40; $pageH = $hmm + 40;   // 20 mm margin all round
    file_put_contents(__DIR__ . "/door/src/$key.html", "<!doctype html><html><head><meta charset=\"utf-8\"><style>@page{size:{$pageW}mm {$pageH}mm;margin:0}html,body{margin:0}"
        . "body{width:{$pageW}mm;height:{$pageH}mm;position:relative;font:3.2mm Arial,sans-serif;color:#555}"
        . "svg{position:absolute;left:20mm;top:20mm;width:{$wmm}mm;height:{$hmm}mm}"
        . ".note{position:absolute;left:20mm;top:7mm}</style></head><body>"
        . "<div class=\"note\">Unify Coding — acrylic mirror cut file · {$wmm} × {$hmm} mm · 100% scale · cut the black shapes</div>"
        . "<svg viewBox=\"0 0 {$c['vb'][0]} {$c['vb'][1]}\" fill=\"#000\">{$c['paths']}</svg></body></html>\n");
    $doorManifest[] = "$key {$wmm} {$hmm}";
}

// Mockup: aluminium door with the mirror logo (scale 0.4 px per mm, rendered at 2x)
$s = 0.4;
$dw = $door['door_w_mm'] * $s; $dh = $door['door_h_mm'] * $s;
$lw = $door['logo_w_mm'] * $s; $lh = $lw * 172 / 1148;
$ly = ($door['door_h_mm'] - $door['logo_center_mm']) * $s - $lh / 2;
$mw = $door['mono_w_mm'] * $s; $mh = $mw * 172 / 207;
$fullPaths = logoPaths($logoFile); $monoPaths = logoPaths($logoFile, 210);
$mirrorDefs = '<defs><linearGradient id="mir" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#ffffff"/><stop offset=".35" stop-color="#b9bec4"/><stop offset=".5" stop-color="#f4f6f8"/><stop offset=".7" stop-color="#8e949b"/><stop offset="1" stop-color="#e6e9ec"/></linearGradient></defs>';
$doorPanel = function ($label, $svgInner, $vbW, $vbH, $w, $h) use ($dw, $dh, $ly, $s, $door, $mirrorDefs) {
    $x = ($dw - $w) / 2;
    $y = ($door['door_h_mm'] - $door['logo_center_mm']) * $s - $h / 2;
    return <<<D
  <figure style="margin:0;display:flex;flex-direction:column;align-items:center;gap:14px;">
    <div style="position:relative;width:{$dw}px;height:{$dh}px;border-radius:4px;padding:16px;background:linear-gradient(90deg,#8d939a,#d9dde1 30%,#a7adb3 55%,#e3e6e9 80%,#9aa0a6);box-shadow:0 20px 40px rgba(0,0,0,.35);">
      <div style="position:absolute;inset:16px;border-radius:2px;background:repeating-linear-gradient(90deg,#3a3d42 0 2px,#34373c 2px 4px);box-shadow:inset 0 0 0 2px #2a2c30;"></div>
      <div style="position:absolute;right:30px;top:46%;width:10px;height:120px;border-radius:6px;background:linear-gradient(90deg,#c9cdd2,#f5f6f7,#9aa0a6);box-shadow:0 2px 6px rgba(0,0,0,.4);"></div>
      <svg viewBox="0 0 {$vbW} {$vbH}" style="position:absolute;left:{$x}px;top:{$y}px;width:{$w}px;height:{$h}px;filter:drop-shadow(0 1px 1px rgba(0,0,0,.5));" fill="url(#mir)">$mirrorDefs$svgInner</svg>
    </div>
    <figcaption style="font:600 15px Roboto,Arial;color:#f3f2ee;">$label</figcaption>
  </figure>
D;
};
$optA = $doorPanel("Option A — full logo, {$door['logo_w_mm']} mm wide", $fullPaths, 1148, 172, $lw, $lh);
$optB = $doorPanel("Option B — UC monogram, {$door['mono_w_mm']} mm wide", $monoPaths, 207, 172, $mw, $mh);
$floorToCentre = $door['logo_center_mm'];
$doorCss = str_replace("'../../assets/", "'../../../assets/", $baseCss);
file_put_contents(__DIR__ . '/door/src/mockup.html', "<!doctype html><html><head><meta charset=\"utf-8\"><style>$doorCss html,body{width:1000px;height:1080px}</style></head><body>"
    . "<div style=\"width:1000px;height:1080px;background:#1c1d21;color:#f3f2ee;padding:36px 40px;display:flex;flex-direction:column;gap:24px;\">"
    . "<div><div class=\"display\" style=\"font-size:34px;\">Door branding — <span class=\"accent\">acrylic mirror</span></div>"
    . "<div style=\"font-size:15px;color:#a3a4ad;margin-top:8px;\">Laser-cut 3 mm silver mirror acrylic on aluminium door · door {$door['door_w_mm']} × {$door['door_h_mm']} mm · logo centre {$floorToCentre} mm from floor</div></div>"
    . "<div style=\"display:flex;gap:60px;justify-content:center;\">$optA$optB</div></div></body></html>\n");
file_put_contents(__DIR__ . '/door/src/manifest.txt', implode("\n", $doorManifest) . "\n");
echo "Wrote door branding cut files + mockup to door/\n";

echo "Wrote " . count($manifest) . " boards to src/\n";

// A5 flyers (front and back) for the academy.
require __DIR__ . '/flyers.php';

// The visiting card (front and back).
require __DIR__ . '/cards.php';

