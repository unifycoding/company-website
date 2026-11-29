<?php
/**
 * Unify Academy — A5 flyers (front and back), included from build.php.
 *
 * Unlike the boards, flyers are reprinted for each campaign, so they carry the packages, prices and batch timings.
 * Edit $flyer below, then run ./build.sh. Output: flyers/print/*.pdf (send these), flyers/print/*.png (300 DPI),
 * flyers/preview/*.png (to share on WhatsApp).
 *
 * Laid out in real millimetres on an A5 page (148 × 210 mm).
 */

if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

$flyer = [
    'instructor'   => 'Sachin Kumar',
    'years'        => $config['highlights'][0][0],   // e.g. "11+", from the career start in build.php
    'agencySince'  => 2022,
    'freelanceSince' => 2021,
    'stack'        => ['PHP', 'Laravel', 'JavaScript', 'Node.js', 'Express', 'React', 'Next.js', 'Vue', 'Nuxt', 'Python'],
    'seats'        => 4,
    'freeSession'  => 'Every Saturday, 11:00 AM',
    'batches'      => [['Morning', '10:00 – 11:30 AM'], ['Evening', '5:30 – 7:00 PM']],
    'days'         => 'Monday to Friday',
    'packages'     => [
        [
            'duration' => '6 weeks',
            'name'     => 'Summer & winter training',
            'for'      => 'For the 4–6 week training your college asks for, or a fast start after graduation.',
            'points'   => ['One track: PHP & Laravel, JavaScript & Node.js, or Python', 'Git, GitHub and SQL the way teams use them', 'Build and deploy one real project', 'Code reviews on every step', 'Certificate on completion'],
            'price'    => '16,999',
            'priceNote'=> 'incl. GST',
            'hours'    => 'Monday to Friday · 1½ hours a day',
            'dark'     => false,
        ],
        [
            'duration' => '6 months',
            'name'     => 'Job-ready industrial training',
            'for'      => 'For final-semester training, or graduates who want a developer job.',
            'points'   => ['Full stack: Laravel API, React, Node.js', 'A supervised project lab every day, after (or before) class', 'Three real projects and a team capstone', 'Resume, GitHub profile and interview practice', 'Certificate stating 520 hours'],
            'price'    => '54,999',
            'priceNote'=> 'incl. GST · pay in 3 instalments',
            'hours'    => 'Monday to Friday · 4 hours a day (class + lab)',
            'dark'     => true,
        ],
    ],
    'basics'       => ['HTML and CSS', 'JavaScript basics', 'Logic in C or C++', 'SQL basics'],
];

$fCss = str_replace("'../../assets/", "'../../../assets/", explode(':root', $baseCss, 2)[0]) . <<<CSS
:root { --ink:#0e0e10; --ink2:#3c3d44; --bg:#f6f5f1; --line:#e2e0d9; --muted:#6d6f78; --accent:#ff4d2e; --deep:#b5361f; --peach:#ffe3d8; --peach2:#ffc6b3; --dmuted:#a3a4ad; }
* { box-sizing: border-box; margin: 0; padding: 0; }
@page { size: 148mm 210mm; margin: 0; }
html, body { width: 148mm; height: 210mm; overflow: hidden; }
body { font-family: 'Roboto', Arial, sans-serif; color: var(--ink); font-size: 8.5pt; line-height: 1.4; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
.page { position: relative; width: 148mm; height: 210mm; overflow: hidden; display: flex; flex-direction: column; }
.display { font-family: 'Jaapokki', Arial, sans-serif; font-weight: 400; text-transform: uppercase; line-height: .95; letter-spacing: .01em; }
.accent { color: var(--accent); }
.eyebrow { display: inline-flex; align-items: center; gap: 2mm; font-weight: 700; letter-spacing: .16em; text-transform: uppercase; font-size: 6.5pt; color: var(--deep); }
.eyebrow::before { content: ''; width: 7mm; height: .5mm; background: var(--accent); }
.grid-bg { position: absolute; inset: 0; background-image: linear-gradient(to right, rgba(14,14,16,.05) .2mm, transparent .2mm), linear-gradient(to bottom, rgba(14,14,16,.05) .2mm, transparent .2mm); background-size: 6mm 6mm; }
.qr { background: #fff; display: block; }
.qr svg { display: block; width: 100%; height: 100%; }
.tick { list-style: none; }
.tick li { display: flex; gap: 1.6mm; padding: 1.1mm 0; border-bottom: .2mm solid var(--line); }
.tick li::before { content: '✔'; color: var(--accent); font-weight: 700; flex: none; }
.chip { display: inline-block; border-radius: 99mm; padding: .9mm 2.6mm; font-weight: 700; font-size: 7pt; }
CSS;

$addrTwo = preg_replace('/,\s*(?=Ambala)/', ',<br>', h($config['address']), 1);
$addrOne = h($config['address']);
$wa = h($config['phone']);

// ---- Front -------------------------------------------------------------------------------------------------------
$cards = '';
foreach ($flyer['packages'] as $p) {
    $dark = $p['dark'];
    $points = implode('', array_map(fn ($pt) => '<li style="' . ($dark ? 'border-color:#2c2c33;' : '') . '">' . h($pt) . '</li>', $p['points']));
    $bg = $dark ? 'background:var(--ink);color:#f3f2ee;' : 'background:#fff;border:.35mm solid var(--ink);';
    $sub = $dark ? 'color:var(--dmuted);' : 'color:var(--ink2);';
    $cards .= <<<HTML
<div style="{$bg}border-radius:4mm;padding:4mm 3.6mm 3.4mm;display:flex;flex-direction:column;">
  <div class="display" style="font-size:21pt;">{$p['duration']}</div>
  <div style="font-weight:700;font-size:9.5pt;margin-top:1.6mm;" class="accent">{$p['name']}</div>
  <div style="font-size:7.6pt;{$sub}margin-top:1.2mm;line-height:1.4;">{$p['for']}</div>
  <ul class="tick" style="font-size:7.8pt;margin-top:2.4mm;">$points</ul>
  <div style="font-size:7pt;{$sub}margin-top:2.4mm;">🕒 {$p['hours']}</div>
  <div style="margin-top:auto;padding-top:2.4mm;">
    <span class="display" style="font-size:18pt;">₹{$p['price']}</span>
    <div style="font-size:7pt;{$sub}margin-top:.8mm;">{$p['priceNote']}</div>
  </div>
</div>
HTML;
}

$front = <<<HTML
<div class="page" style="background:var(--bg);padding:8mm 8mm 6mm;">
  <div class="grid-bg"></div>
  <div style="position:absolute;right:-22mm;top:16mm;width:62mm;height:62mm;border-radius:50%;border:9mm solid rgba(255,77,46,.08);"></div>
  <div style="position:relative;display:flex;justify-content:space-between;align-items:center;">
    <img src="$logoDark" alt="Unify Coding" style="height:5.4mm;width:auto;">
    <span class="chip" style="background:var(--ink);color:#fff;">Ambala</span>
  </div>

  <div class="eyebrow" style="margin-top:6mm;position:relative;">Unify Academy</div>
  <div class="display" style="font-size:31pt;margin-top:2.4mm;position:relative;">Industrial<br><span class="accent">training</span></div>
  <div style="font-size:9pt;color:var(--ink2);margin-top:2.6mm;line-height:1.45;position:relative;max-width:118mm;">
    <b style="color:var(--ink);">For graduates and final-year students who are serious about a developer job.</b>
    Learn in person from a working developer with {$flyer['years']} years of experience.
  </div>
  <div style="display:flex;flex-wrap:wrap;gap:1.6mm;margin-top:3mm;position:relative;">
    <span class="chip" style="background:var(--accent);color:#fff;">Only {$flyer['seats']} students per batch</span>
    <span class="chip" style="background:#fff;border:.3mm solid var(--ink);">Interview before you enrol</span>
    <span class="chip" style="background:#fff;border:.3mm solid var(--ink);">Certificate</span>
  </div>

  <div style="display:grid;grid-template-columns:1fr 1fr;gap:3mm;margin-top:4mm;position:relative;flex:1;min-height:0;">$cards</div>

  <div style="margin-top:3.4mm;background:var(--peach);border:.3mm solid var(--peach2);border-radius:3.4mm;padding:2.6mm 3.4mm;display:flex;align-items:center;gap:3mm;position:relative;">
    <div class="display" style="font-size:15pt;color:var(--accent);">Free</div>
    <div style="font-size:7.5pt;line-height:1.4;"><b>First session free · {$flyer['freeSession']}.</b> See a real class and ask anything before you decide. Book on WhatsApp <b>{$wa}</b></div>
  </div>

  <div style="margin-top:3mm;display:flex;gap:3.4mm;align-items:center;position:relative;">
    <div class="qr" style="width:20mm;height:20mm;padding:1mm;border-radius:1.6mm;border:.3mm solid var(--line);flex:none;">$qrAcademy</div>
    <div style="flex:1;min-width:0;">
      <div class="display" style="font-size:13pt;">Scan to apply</div>
      <div style="font-weight:700;font-size:9pt;margin-top:1mm;">{$config['academy']}</div>
      <div style="font-size:6.8pt;color:var(--ink2);margin-top:1mm;line-height:1.35;">📍 $addrOne<br>☎ {$wa} &nbsp;·&nbsp; {$config['email']}</div>
    </div>
  </div>
</div>
HTML;

// ---- Back --------------------------------------------------------------------------------------------------------
$steps = [
    ['Come to a free session', 'Any Saturday at 11:00 AM. Optional, but the best way to choose.'],
    ['Apply online', 'Scan the QR code or visit ' . $config['academy'] . '. Takes 5 minutes.'],
    ['Short interview', 'About 30 minutes on your basics and your goals.'],
    ['Enrol and start', 'Pick the morning or evening batch. Classes ' . $flyer['days'] . '.'],
];
$stepHtml = implode('', array_map(fn ($i, $s) => '<div style="display:flex;gap:2.6mm;align-items:flex-start;padding:2mm 0;border-bottom:.2mm solid var(--line);"><span class="display" style="font-size:14pt;color:var(--accent);width:6mm;flex:none;">' . ($i + 1) . '</span><div><div style="font-weight:700;font-size:8.5pt;">' . h($s[0]) . '</div><div style="font-size:7.3pt;color:var(--ink2);margin-top:.4mm;">' . h($s[1]) . '</div></div></div>', array_keys($steps), $steps));

$why = [
    ['Small batches', "Never more than {$flyer['seats']} students, so every line of your code gets reviewed."],
    ['Real projects', 'Built, reviewed and deployed live, the way our agency ships client work.'],
    ['A real office', 'Classes in person at our development studio, not a lecture hall.'],
    ['Certificate and GST invoice', 'A verifiable certificate on completion, and a proper invoice for your fees.'],
];
$whyHtml = implode('', array_map(fn ($w) => '<div style="background:#fff;border:.25mm solid var(--line);border-radius:2.6mm;padding:2.4mm 2.8mm;"><div style="font-weight:700;font-size:8pt;">' . h($w[0]) . '</div><div style="font-size:7pt;color:var(--ink2);margin-top:.6mm;line-height:1.35;">' . h($w[1]) . '</div></div>', $why));

$stackChips = implode('', array_map(fn ($s) => '<span class="chip" style="border:.25mm solid #3a3a42;color:#e8e7e3;font-weight:500;font-size:6.5pt;padding:.6mm 2mm;">' . h($s) . '</span>', $flyer['stack']));
$batchRows = implode('', array_map(fn ($b) => '<div style="display:flex;justify-content:space-between;padding:1.2mm 0;border-bottom:.2mm solid var(--peach2);"><b>' . h($b[0]) . '</b><span>' . h($b[1]) . '</span></div>', $flyer['batches']));
$basicsList = implode('', array_map(fn ($b) => '<li>' . h($b) . '</li>', $flyer['basics']));

$back = <<<HTML
<div class="page" style="background:var(--bg);padding:8mm 8mm 6mm;">
  <div class="grid-bg"></div>
  <div style="position:relative;display:flex;justify-content:space-between;align-items:center;">
    <img src="$logoDark" alt="Unify Coding" style="height:5.4mm;width:auto;">
    <span class="eyebrow">Unify Academy</span>
  </div>

  <div style="display:grid;grid-template-columns:1.15fr 1fr;gap:5mm;margin-top:6mm;position:relative;">
    <div>
      <div class="display" style="font-size:20pt;">How to <span class="accent">join</span></div>
      <div style="margin-top:2mm;border-top:.35mm solid var(--ink);">$stepHtml</div>
    </div>
    <div style="display:flex;flex-direction:column;gap:3mm;">
      <div style="background:var(--peach);border:.3mm solid var(--peach2);border-radius:3mm;padding:3mm;">
        <div style="font-size:6.5pt;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:var(--deep);">Batches · {$flyer['days']}</div>
        <div style="margin-top:1.2mm;font-size:8pt;">$batchRows</div>
        <div style="font-size:7pt;color:var(--ink2);margin-top:1.4mm;">{$flyer['seats']} seats in each. 6 months: plus the project lab, <span style="white-space:nowrap;">11:30 AM – 2:00 PM</span> (morning) or <span style="white-space:nowrap;">3:00 – 5:30 PM</span> (evening).</div>
      </div>
      <div style="background:#fff;border:.25mm solid var(--line);border-radius:3mm;padding:3mm;">
        <div style="font-size:6.5pt;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:var(--muted);">Come prepared</div>
        <div style="font-size:7pt;color:var(--ink2);margin-top:1mm;">The interview checks these basics:</div>
        <ul class="tick" style="font-size:7.5pt;margin-top:1mm;">$basicsList</ul>
      </div>
    </div>
  </div>

  <div style="display:grid;grid-template-columns:1fr 1fr;gap:2.4mm;margin-top:6mm;position:relative;">$whyHtml</div>

  <div style="margin-top:6mm;background:var(--ink);color:#f3f2ee;border-radius:4mm;padding:4mm;position:relative;overflow:hidden;">
    <div style="position:absolute;right:-12mm;top:-12mm;width:34mm;height:34mm;border-radius:50%;border:6mm solid rgba(255,77,46,.18);"></div>
    <div style="font-size:6.5pt;font-weight:700;letter-spacing:.16em;text-transform:uppercase;color:var(--dmuted);">Your instructor</div>
    <div class="display" style="font-size:17pt;margin-top:1.6mm;">{$flyer['instructor']}</div>
    <div style="font-size:7.8pt;color:#d6d6dc;margin-top:1.6mm;line-height:1.45;position:relative;max-width:112mm;">
      Full-stack developer for <b style="color:#fff;">{$flyer['years']} years</b>. Founder of Unify Coding, a web and app development agency, since {$flyer['agencySince']}, and a freelancer for clients in India and abroad since {$flyer['freelanceSince']}. You learn the way his team works.
    </div>
    <div style="display:flex;flex-wrap:wrap;gap:1.2mm;margin-top:2.6mm;position:relative;">$stackChips</div>
  </div>

  <div style="margin-top:auto;padding-top:3mm;display:flex;justify-content:space-between;align-items:flex-end;gap:4mm;position:relative;font-size:7pt;color:var(--ink2);line-height:1.4;">
    <div>📍 $addrTwo</div>
    <div style="text-align:right;"><b style="color:var(--ink);font-size:8.5pt;">☎ {$wa}</b><br>{$config['academy']} · {$config['email']}<br><span style="font-size:6pt;letter-spacing:.08em;">GSTIN {$config['gst']}</span></div>
  </div>
</div>
HTML;

// ---- Write -------------------------------------------------------------------------------------------------------
@mkdir(__DIR__ . '/flyers/src', 0755, true);
$flyerLogo = fn ($html) => str_replace("src=\"$assets/", "src=\"../$assets/", $html);
foreach (['flyer-a5-front' => $front, 'flyer-a5-back' => $back] as $name => $body) {
    file_put_contents(__DIR__ . "/flyers/src/$name.html", "<!doctype html>\n<html lang=\"en\"><head><meta charset=\"utf-8\"><title>$name</title>\n<style>\n$fCss\n</style></head>\n<body>\n" . $flyerLogo($body) . "\n</body></html>\n");
}
file_put_contents(__DIR__ . '/flyers/src/manifest.txt', "flyer-a5-front\nflyer-a5-back\n");
echo "Wrote A5 flyers to flyers/src/\n";
