#!/bin/bash
# Builds the shop signage: generates HTML (build.php), then renders with headless Chrome.
#   print/<board>.pdf  — vector PDF at real board size (send this to the printer)
#   print/<board>.png  — 100 DPI raster at real board size
#   preview/<board>.png — small preview (10 px per inch)
set -euo pipefail
cd "$(dirname "$0")"
CHROME="/Applications/Google Chrome.app/Contents/MacOS/Google Chrome"
DPI_SCALE="${DPI_SCALE:-10}"   # 10 => 100 DPI print PNG

php build.php
mkdir -p print preview

while read -r name w h; do
  [ -z "$name" ] && continue
  url="file://$PWD/src/$name.html"
  echo "Rendering $name (${w}x${h} layout px)"
  "$CHROME" --headless=new --disable-gpu --hide-scrollbars --allow-file-access-from-files \
    --virtual-time-budget=3000 --window-size="$w,$h" --force-device-scale-factor=1 \
    --screenshot="$PWD/preview/$name.png" "$url" >/dev/null 2>&1
  "$CHROME" --headless=new --disable-gpu --hide-scrollbars --allow-file-access-from-files \
    --virtual-time-budget=3000 --window-size="$w,$h" --force-device-scale-factor="$DPI_SCALE" \
    --screenshot="$PWD/print/$name.png" "$url" >/dev/null 2>&1
  "$CHROME" --headless=new --disable-gpu --allow-file-access-from-files \
    --virtual-time-budget=3000 --no-pdf-header-footer \
    --print-to-pdf="$PWD/print/$name.pdf" "$url" >/dev/null 2>&1
done < src/manifest.txt

# Door branding: real-size vector PDFs of the cut files + a mockup image
while read -r name w h; do
  [ -z "$name" ] && continue
  echo "Rendering door cut file $name (${w} x ${h} mm)"
  "$CHROME" --headless=new --disable-gpu --allow-file-access-from-files --virtual-time-budget=2000 \
    --no-pdf-header-footer --print-to-pdf="$PWD/door/cut-files/$name.pdf" "file://$PWD/door/src/$name.html" >/dev/null 2>&1
done < door/src/manifest.txt
"$CHROME" --headless=new --disable-gpu --hide-scrollbars --allow-file-access-from-files --virtual-time-budget=3000 \
  --window-size=1000,1080 --force-device-scale-factor=2 \
  --screenshot="$PWD/door/door-branding-mockup.png" "file://$PWD/door/src/mockup.html" >/dev/null 2>&1

# A5 flyers: real-size PDF, 300 DPI PNG and a preview (A5 is 560 x 794 CSS px).
mkdir -p flyers/print flyers/preview
while read -r name; do
  [ -z "$name" ] && continue
  url="file://$PWD/flyers/src/$name.html"
  echo "Rendering flyer $name"
  "$CHROME" --headless=new --disable-gpu --hide-scrollbars --allow-file-access-from-files \
    --virtual-time-budget=3000 --window-size=560,794 --force-device-scale-factor=3.125 \
    --screenshot="$PWD/flyers/print/$name.png" "$url" >/dev/null 2>&1
  "$CHROME" --headless=new --disable-gpu --hide-scrollbars --allow-file-access-from-files \
    --virtual-time-budget=3000 --window-size=560,794 --force-device-scale-factor=2 \
    --screenshot="$PWD/flyers/preview/$name.png" "$url" >/dev/null 2>&1
  "$CHROME" --headless=new --disable-gpu --allow-file-access-from-files \
    --virtual-time-budget=3000 --no-pdf-header-footer \
    --print-to-pdf="$PWD/flyers/print/$name.pdf" "$url" >/dev/null 2>&1
done < flyers/src/manifest.txt

# Visiting card, 3.5 x 2 in (336 x 192 CSS px): real-size PDF, 600 DPI PNG and a preview.
mkdir -p cards/print cards/preview
while read -r name; do
  [ -z "$name" ] && continue
  url="file://$PWD/cards/src/$name.html"
  echo "Rendering card $name"
  "$CHROME" --headless=new --disable-gpu --hide-scrollbars --allow-file-access-from-files \
    --virtual-time-budget=3000 --window-size=336,192 --force-device-scale-factor=6.25 \
    --screenshot="$PWD/cards/print/$name.png" "$url" >/dev/null 2>&1
  "$CHROME" --headless=new --disable-gpu --hide-scrollbars --allow-file-access-from-files \
    --virtual-time-budget=3000 --window-size=336,192 --force-device-scale-factor=3 \
    --screenshot="$PWD/cards/preview/$name.png" "$url" >/dev/null 2>&1
  "$CHROME" --headless=new --disable-gpu --allow-file-access-from-files \
    --virtual-time-budget=3000 --no-pdf-header-footer \
    --print-to-pdf="$PWD/cards/print/$name.pdf" "$url" >/dev/null 2>&1
done < cards/src/manifest.txt

echo "Done. See print/, preview/, door/, flyers/ and cards/."
