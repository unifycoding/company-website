# Unify Coding — shop signage

| File | Board | Size |
|---|---|---|
| `1-shop-board-12x3ft` | Shop name board / fascia above the shop | 12 × 3 ft |
| `2-hoarding-flex-8x4ft` | Hoarding / flex banner (agency + academy) | 8 × 4 ft |
| `3-academy-standee-2.5x6ft` | Roll-up standee — Unify Academy (students) | 2.5 × 6 ft |
| `4-agency-standee-2.5x6ft` | Roll-up standee — web & app services | 2.5 × 6 ft |
| `5-hiring-aframe-2x3ft` | A-frame / table board — We're hiring | 2 × 3 ft |
| `6-projecting-sign-2x2ft` | Projecting / hanging sign (sticks out from the shopfront) — **double-sided: print the same file on both faces** | 2 × 2 ft |

## For the printer
- **Send `print/*.pdf`** — vector, exact real-world size, sharp at any scale.
- `print/*.png` — 100 DPI raster at full size, if the printer asks for an image.
- `preview/*.png` — small previews to share on WhatsApp etc.
- Ask for star/flex or vinyl; add bleed/eyelets at the printer if they need it.

## Changing text
Edit `$config` at the top of `build.php` (phone, address, courses, stats, roles…), then run:

    ./build.sh

This folder is blocked from the website by `.htaccess`; you don't need to upload it.

## Flyers — A5, front and back
| File | Side |
|---|---|
| `flyers/print/flyer-a5-front.pdf` | Front: the two packages, prices, free Saturday session, QR to apply |
| `flyers/print/flyer-a5-back.pdf` | Back: how to join, batches, basics for the interview, instructor |

- **Send the PDFs** (vector, exactly A5 = 148 × 210 mm). `flyers/print/*.png` are 300 DPI if the printer wants images; `flyers/preview/*.png` are for WhatsApp.
- Ask for A5, double-sided, 130–170 gsm matte or gloss, full colour to the edge (the printer adds bleed and trims).
- Flyers carry packages, prices and batch timings (unlike the boards), so reprint when those change: edit `$flyer` at the top of `flyers.php`, then run `./build.sh`.

## Visiting card — 3.5 × 2 in, front and back
| File | Side |
|---|---|
| `cards/print/card-front.pdf` | Front: the UC monogram, Unify Coding, "Web · Apps · Design · Academy" |
| `cards/print/card-back.pdf` | Back: name, title, phone, email, both websites, address, and a QR code that saves the contact |

- **Send the PDFs** (vector, exactly 88.9 × 50.8 mm). `cards/print/*.png` are 600 DPI; `cards/preview/*.png` are for a quick look.
- Ask for 350–400 gsm matte, double-sided, full colour to the edge (the printer adds bleed and trims); matte lamination keeps the dark front from scuffing.
- Change the name, title or details in `$card` at the top of `cards.php`, then run `./build.sh`.

## Door branding — acrylic mirror (laser-cut)
`door/door-branding-mockup.png` shows both options on a 900 × 2100 mm aluminium door.

| Cut file | Size | Use |
|---|---|---|
| `door/cut-files/logo-600mm.svg` / `.pdf` | 600 × 89.9 mm | Full logo across the door |
| `door/cut-files/monogram-300mm.svg` / `.pdf` | 300 × 249.3 mm | "UC" monogram |

For the laser-cutting shop:
- Material: **3 mm silver mirror acrylic** (gold / rose-gold also work with the same files).
- Files are **100% scale vector** — cut along the outlines of the black shapes. Open the SVG/PDF in CorelDRAW/Illustrator; they can export DXF if their machine needs it.
- Not mirrored: letters are stuck on the **front** face of the door.
- Fixing: 3M VHB double-sided tape on a clean, degreased surface; ask for a **transfer/application tape** so all letters go on in one piece and stay aligned.
- Placement: centre the logo horizontally; logo centre ~1500 mm from the floor (eye level).
- Keep the protective film on the mirror until fixed.

Change door/logo sizes in the `$door` settings in `build.php`, then run `./build.sh`.
