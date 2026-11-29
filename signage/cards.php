<?php
/**
 * Unify Coding — visiting card, front and back, included from build.php.
 *
 * Standard Indian size, 3.5 × 2 in (88.9 × 50.8 mm), laid out in real millimetres. Edit $card below, then run ./build.sh.
 * Output: cards/print/*.pdf (send these), cards/print/*.png (600 DPI), cards/preview/*.png.
 *
 * The QR code on the back is a vCard: scanning it offers to save the contact (name, phone, email, website). The
 * address is left out of it, as it's printed on the card, to keep the code coarse enough to scan easily.
 */

if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

$card = [
    'name'     => 'Sachin Kumar',
    'title'    => 'Founder · Full-stack developer',
    'tagline'  => 'Web · Apps · Design · Academy',
    'phone'    => $config['phone'],
    'email'    => $config['email'],
    'website'  => $config['website'],
    'academy'  => $config['academy'],
    'address'  => 'First Floor, 2326/7, Jogiwara, Old Town, Ambala 134003',
];

// vCard 3.0 for the QR code. Values are escaped as the format asks (commas and semicolons).
$vEscape = fn ($value) => str_replace([',', ';'], ['\,', '\;'], $value);
$nameParts = explode(' ', $card['name'], 2);
$vcard = implode("\r\n", [
    'BEGIN:VCARD',
    'VERSION:3.0',
    'N:' . $vEscape($nameParts[1] ?? '') . ';' . $vEscape($nameParts[0]) . ';;;',
    'FN:' . $vEscape($card['name']),
    'ORG:Unify Coding',
    'TITLE:' . $vEscape('Founder, full-stack developer'),
    'TEL;TYPE=CELL:' . preg_replace('/[^\d+]/', '', $card['phone']),
    'EMAIL:' . $card['email'],
    'URL:https://' . $card['website'],
    'END:VCARD',
]);
$qrContact = qr($vcard);

$cCss = str_replace("'../../assets/", "'../../../assets/", explode(':root', $baseCss, 2)[0]) . <<<CSS
:root { --ink:#0e0e10; --ink2:#3c3d44; --bg:#f6f5f1; --line:#e2e0d9; --muted:#6d6f78; --accent:#ff4d2e; --dmuted:#a3a4ad; }
* { box-sizing: border-box; margin: 0; padding: 0; }
@page { size: 88.9mm 50.8mm; margin: 0; }
html, body { width: 88.9mm; height: 50.8mm; overflow: hidden; }
body { font-family: 'Roboto', Arial, sans-serif; color: var(--ink); -webkit-print-color-adjust: exact; print-color-adjust: exact; }
.card { position: relative; width: 88.9mm; height: 50.8mm; overflow: hidden; }
.display { font-family: 'Jaapokki', Arial, sans-serif; font-weight: 400; text-transform: uppercase; line-height: .95; letter-spacing: .02em; }
.qr { background: #fff; display: block; }
.qr svg { display: block; width: 100%; height: 100%; }
.row { display: flex; gap: 1.6mm; align-items: baseline; }
.row i { font-style: normal; color: var(--accent); width: 2.6mm; flex: none; font-size: 5.6pt; text-align: center; }
CSS;

$cardFront = <<<HTML
<div class="card" style="background:var(--ink);color:#fff;display:flex;align-items:center;justify-content:center;">
  <div style="position:absolute;inset:0;background-image:linear-gradient(to right, rgba(255,255,255,.045) .15mm, transparent .15mm),linear-gradient(to bottom, rgba(255,255,255,.045) .15mm, transparent .15mm);background-size:4mm 4mm;"></div>
  <div style="position:absolute;right:-9mm;bottom:-11mm;width:28mm;height:28mm;border-radius:50%;border:4.5mm solid rgba(255,77,46,.16);"></div>
  <div style="position:relative;display:flex;flex-direction:column;align-items:center;text-align:center;">
    <div style="height:12mm;color:#fff;">$ucMark</div>
    <div class="display" style="font-size:11pt;margin-top:3mm;letter-spacing:.06em;">Unify Coding</div>
    <div style="width:7mm;height:.6mm;background:var(--accent);margin-top:2.2mm;"></div>
    <div style="font-size:5.4pt;font-weight:500;letter-spacing:.22em;text-transform:uppercase;margin-top:2.2mm;color:#e8e7e3;">{$card['tagline']}</div>
  </div>
</div>
HTML;

$cardBack = <<<HTML
<div class="card" style="background:var(--bg);padding:4.6mm 4.6mm 4mm 5.2mm;display:flex;gap:3.6mm;">
  <div style="position:absolute;left:0;top:0;bottom:0;width:1.2mm;background:var(--accent);"></div>
  <div style="flex:1;min-width:0;display:flex;flex-direction:column;">
    <img src="$logoDark" alt="Unify Coding" style="height:3.4mm;width:auto;align-self:flex-start;">
    <div class="display" style="font-size:12.5pt;margin-top:3.4mm;">{$card['name']}</div>
    <div style="font-size:6.2pt;font-weight:700;color:var(--accent);margin-top:1.2mm;letter-spacing:.02em;">{$card['title']}</div>
    <div style="margin-top:auto;display:grid;gap:.9mm;font-size:6.1pt;line-height:1.25;color:var(--ink2);">
      <div class="row"><i>☎</i><b style="color:var(--ink);font-size:6.8pt;">{$card['phone']}</b></div>
      <div class="row"><i>✉</i><span>{$card['email']}</span></div>
      <div class="row"><i>◆</i><span>{$card['website']} &nbsp;·&nbsp; {$card['academy']}</span></div>
      <div class="row"><i>⌖</i><span>{$card['address']}</span></div>
    </div>
  </div>
  <div style="flex:none;width:17mm;display:flex;flex-direction:column;align-items:center;justify-content:flex-end;gap:1mm;">
    <div class="qr" style="width:17mm;height:17mm;padding:.8mm;border-radius:1mm;border:.2mm solid var(--line);">$qrContact</div>
    <div style="font-size:4.8pt;color:var(--muted);text-align:center;letter-spacing:.04em;">Scan to save contact</div>
  </div>
</div>
HTML;

@mkdir(__DIR__ . '/cards/src', 0755, true);
foreach (['card-front' => $cardFront, 'card-back' => $cardBack] as $name => $body) {
    $body = str_replace("src=\"$assets/", "src=\"../$assets/", $body);
    file_put_contents(__DIR__ . "/cards/src/$name.html", "<!doctype html>\n<html lang=\"en\"><head><meta charset=\"utf-8\"><title>$name</title>\n<style>\n$cCss\n</style></head>\n<body>\n$body\n</body></html>\n");
}
file_put_contents(__DIR__ . '/cards/src/manifest.txt', "card-front\ncard-back\n");
echo "Wrote the visiting card to cards/src/\n";
