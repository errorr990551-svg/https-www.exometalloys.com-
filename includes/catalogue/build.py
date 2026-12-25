"""Make the company brochure and the five product catalogues in exomet/catalog/.

Run: python3 includes/catalogue/build.py [folder for the PDFs]
Sizes come from SIZES below. Alloys and standards come from the website's product pages, and contact details from includes/db.php.
"""
import html
import re
import subprocess
import sys
import tempfile
from pathlib import Path

from data import FAMILIES, GROUPS, ROOT, alloys, settings

OUT = Path(sys.argv[1]).resolve() if len(sys.argv) > 1 else ROOT / 'exomet/catalog'
S = settings()
ALLOYS = alloys()
e = html.escape

SIZES = {
    'seamless-pipe-tube': [('Outside diameter', '3 to 600 mm'), ('Wall', '0.5 to 30 mm'), ('Length', '0.5 to 12 m')],
    'welded-pipe-tube': [('Outside diameter', '6 to 200 mm'), ('Wall', '0.35 to 6 mm'), ('Length', '0.5 to 12 m')],
    'capillary-tube': [('Outside diameter', '0.4 to 16 mm'), ('Wall', '0.1 to 3 mm'), ('Length', '0.5 to 12 m')],
    'coil-tube': [('Outside diameter', '0.4 to 16 mm'), ('Wall', '0.1 to 3 mm'), ('Length', '50 to 1000 m')],
    'thick-walled-pipe': [('Outside diameter', '10 to 600 mm'), ('Wall', '2.5 to 100 mm'), ('Length', '0.5 to 12 m')],
    'elbow': [('Pipe size', 'NPS ½ to 48'), ('Schedule', '5 to XXS')],
    'flange': [('Pipe size', 'NPS ½ to 48'), ('Schedule', '5 to XXS'), ('Class', '150 to 2500')],
    'reducer': [('Pipe size', 'NPS ½ to 48'), ('Schedule', '5 to XXS')],
    'tee': [('Pipe size', 'NPS ½ to 48'), ('Schedule', '5 to XXS')],
    'pipe-cap': [('Pipe size', 'NPS ½ to 48'), ('Schedule', '5 to XXS')],
    'round-bar-rod': [('Diameter', '3 to 600 mm'), ('Length', '0.5 to 6 m')],
    'flat-bar': [('Thickness', '0.5 to 200 mm'), ('Width', '1.5 to 250 mm'), ('Length', '0.5 to 6 m')],
    'square-bar': [('Side', '2 to 200 mm'), ('Length', '0.5 to 6 m')],
    'hexagon-bar': [('Across flats', '3 to 180 mm'), ('Length', '0.5 to 6 m')],
    'sheet': [('Thickness', '0.1 to 5 mm'), ('Width', '0.5 to 1 m'), ('Length', '0.7 to 6 m')],
    'plate': [('Thickness', '2.5 to 100 mm'), ('Width', '0.05 to 2 m'), ('Length', '0.1 to 6 m')],
    'coil': [('Thickness', '0.1 to 5 mm'), ('Width', '0.5 to 1.2 m')],
    'strip': [('Thickness', '0.05 to 3 mm'), ('Width', '5 to 200 mm')],
    'wire': [('Diameter', '0.05 to 15 mm')],
    'wire-rod': [('Diameter', '6 to 20 mm')],
    'filler-metal': [('Wire diameter', '0.5 to 1.6 mm'), ('Rod diameter', '1.6 to 6.4 mm'), ('Rod length', '1000 mm')],
    'welding-electrode': [('Diameter', '2 to 5 mm'), ('Length', '350 mm')],
}

# Simple outline drawings, 48 x 48. Class f is filled metal, class n is a line.
DRAW = {
    'seamless-pipe-tube': '<path class="f" fill-rule="evenodd" d="M24 5a19 19 0 1 0 .01 0zM24 11a13 13 0 1 1-.01 0z"/>',
    'welded-pipe-tube': '<path class="f" fill-rule="evenodd" d="M24 5a19 19 0 1 0 .01 0zM24 9a15 15 0 1 1-.01 0z"/><path class="w" d="M24 3v8"/>',
    'capillary-tube': '<path class="f" fill-rule="evenodd" d="M24 15a9 9 0 1 0 .01 0zM24 21a3 3 0 1 1-.01 0z"/>',
    'coil-tube': '<circle class="n" cx="24" cy="24" r="18"/><circle class="n" cx="24" cy="24" r="13"/><circle class="n" cx="24" cy="24" r="8"/><path class="n" d="M42 24v18"/>',
    'thick-walled-pipe': '<path class="f" fill-rule="evenodd" d="M24 5a19 19 0 1 0 .01 0zM24 16a8 8 0 1 1-.01 0z"/>',
    'elbow': '<path class="f" d="M8 42V34A26 26 0 0 1 34 8h8v16h-8A10 10 0 0 0 24 34v8z"/>',
    'flange': '<path class="f" fill-rule="evenodd" d="M24 4a20 20 0 1 0 .01 0zM24 16a8 8 0 1 1-.01 0zM24 7.500a2.300 2.300 0 1 1-.01 0zM24 35.900a2.300 2.300 0 1 1-.01 0zM9.800 21.700a2.300 2.300 0 1 1-.01 0zM38.200 21.700a2.300 2.300 0 1 1-.01 0z"/>',
    'reducer': '<path class="f" d="M5 8h9l20 8h9v16h-9l-20 8H5z"/>',
    'tee': '<path class="f" d="M4 24h12V8h16v16h12v16H4z"/>',
    'pipe-cap': '<path class="f" d="M7 38V28a17 17 0 0 1 34 0v10z"/>',
    'round-bar-rod': '<circle class="f" cx="24" cy="24" r="18"/>',
    'flat-bar': '<path class="f" d="M4 17h40v14H4z"/>',
    'square-bar': '<path class="f" d="M8 8h32v32H8z"/>',
    'hexagon-bar': '<path class="f" d="M14 6h20l10 18-10 18H14L4 24z"/>',
    'sheet': '<path class="f" d="M12 14h34L36 34H2z"/>',
    'plate': '<path class="f" d="M12 10h34L36 28H2z"/><path class="d" d="M2 28h34v9H2zM36 28l10-18v9L36 37z"/>',
    'coil': '<path class="f" fill-rule="evenodd" d="M24 5a19 19 0 1 0 .01 0zM24 17a7 7 0 1 1-.01 0z"/><circle class="l" cx="24" cy="24" r="11"/><circle class="l" cx="24" cy="24" r="15"/>',
    'strip': '<path class="f" d="M4 30L38 8l6 5L10 36z"/>',
    'wire': '<path class="n" d="M4 34c8-26 12 14 20-6S36 4 44 18"/>',
    'wire-rod': '<circle class="n" cx="24" cy="24" r="17"/><circle class="n" cx="24" cy="24" r="12"/>',
    'filler-metal': '<path class="n" d="M8 40L32 8M16 42L40 10"/>',
    'welding-electrode': '<path class="f" d="M12 34L34 8l6 5-22 26z"/><path class="n" d="M15 37L7 45"/>',
}

INTRO = {
    'Pipes': 'Seamless, welded, capillary, coiled and thick-walled pipe and tube in nickel alloys.',
    'Fittings': 'Elbows, flanges, reducers, tees and caps in nickel alloys.',
    'Bars': 'Round, flat, square and hexagon bar in nickel alloys.',
    'Sheets': 'Sheet, plate, coil and strip in nickel alloys.',
    'Wires': 'Wire, wire rod, filler metal and electrodes in nickel alloys.',
}
TITLE = {'Pipes': 'Pipes and Tubes', 'Fittings': 'Pipe Fittings and Flanges', 'Bars': 'Bars and Rods', 'Sheets': 'Sheet, Plate, Coil and Strip', 'Wires': 'Wire and Welding Products'}
# Columns of the alloy table: heading, products that share the standards.
COLUMNS = {
    'Pipes': [('Seamless and thick-walled', ['seamless-pipe-tube', 'thick-walled-pipe']), ('Welded', ['welded-pipe-tube']), ('Capillary and coil tube', ['capillary-tube', 'coil-tube'])],
    'Fittings': [('Elbow, reducer, tee, cap', ['elbow', 'reducer', 'tee', 'pipe-cap']), ('Flange', ['flange'])],
    'Bars': [('Round bar', ['round-bar-rod']), ('Flat, square and hexagon bar', ['flat-bar', 'square-bar', 'hexagon-bar'])],
    'Sheets': [('Sheet and strip', ['sheet', 'strip']), ('Plate and coil', ['plate', 'coil'])],
    'Wires': [('Wire and wire rod', ['wire', 'wire-rod']), ('Filler metal', ['filler-metal']), ('Electrode', ['welding-electrode'])],
}


def cell(alloy, forms):
    made = [f for f in forms if f in alloy['products']]
    if not made:
        return '<span class="none">–</span>'
    codes = alloy['products'][made[0]]
    main = [c for c in codes if c.startswith(('ASTM', 'AWS')) and not c.endswith('M')][:3]
    if main:
        body = main[0].split()[0]
        return e(body + ' ' + ', '.join(c.split(' ', 1)[1] for c in main))
    codes = [re.sub(r'^(BS) ?(\d+) ?(NA\d+)?$', r'\1 \2 \3', c).strip() for c in codes]
    return e(', '.join(codes[:2])) if codes else 'To your specification'


def size_table(forms):
    rows = ''.join(
        f'<tr><td class="pic"><svg viewBox="0 0 48 48" aria-hidden="true">{DRAW[f]}</svg></td><th scope="row">{e(name)}</th><td><ul class="dims">'
        + ''.join(f'<li><span>{e(k)}</span>{e(v)}</li>' for k, v in SIZES[f]) + '</ul></td></tr>'
        for f, name in forms)
    return f'<table class="sizes"><thead><tr><th></th><th scope="col">Product</th><th scope="col">Sizes</th></tr></thead><tbody>{rows}</tbody></table>'


def alloy_table(group):
    cols = COLUMNS[group]
    head = ''.join(f'<th scope="col">{e(c)}</th>' for c, _ in cols)
    body = ''
    for family in FAMILIES:
        rows = [a for a in ALLOYS if a['family'] == family and any(f in a['products'] for _, fs in cols for f in fs)]
        if rows:
            body += f'<tbody><tr class="fam"><th colspan="{3 + len(cols)}" scope="rowgroup">{family}</th></tr>'
            body += ''.join(f'<tr><th scope="row">{e(a["name"])}</th><td>{a["uns"] or "–"}</td><td>{a["wnr"] or "–"}</td>' + ''.join(f'<td>{cell(a, fs)}</td>' for _, fs in cols) + '</tr>' for a in rows)
            body += '</tbody>'
    return f'<table class="alloys"><thead><tr><th scope="col">Alloy</th><th scope="col">UNS</th><th scope="col">W.Nr.</th>{head}</tr></thead>{body}</table>'


CONTACT = f'''<section class="contact"><h2>Contact</h2><div class="three"><dl>
<dt>Contact person</dt><dd>{e(S["contact_person"])}</dd>
<dt>WhatsApp</dt><dd>{e(S["phone"])}</dd>
<dt>Mobile and landline</dt><dd>{e(S["phone2"])}<br>+91 22 66394468</dd></dl><dl>
<dt>Email</dt><dd>{e(S["email"])}<br>{e(S["email2"])}</dd>
<dt>Website</dt><dd>www.exometalloys.com</dd>
<dt>Working hours</dt><dd>{e(S["hours"])}</dd></dl><dl>
<dt>Office</dt><dd>{e(S["address"])}</dd>
<dt>Works and warehouse</dt><dd>{e(S["works_address"])}</dd></dl></div></section>'''

ORDER = '''<section class="order"><h2>How to order</h2><div class="two"><div>
<p>Send us these details for a quote. We reply within 24 hours.</p>
<ol><li>Alloy and standard</li><li>Product and size</li><li>Quantity in pieces or kg</li><li>Any extra test or inspection</li><li>Delivery country</li></ol></div><ul>
<li>Orders start at 1 kg.</li>
<li>Every product comes with an EN 10204 3.1 mill test certificate.</li>
<li>The chemistry of all material is checked before dispatch (100% PMI testing).</li>
<li>TUV, SGS, Lloyd's Register, Bureau Veritas or DNV inspection on request.</li>
<li>Material that fails your inspection is taken back and replaced.</li>
<li>Samples are paid. Prices are given on request.</li></ul></div></section>'''

CSS = '''
@font-face{font-family:Inter;src:url(ROOT/exomet/fonts/inter.woff2);font-weight:100 900}
@font-face{font-family:Jakarta;src:url(ROOT/exomet/fonts/plus-jakarta-sans.woff2);font-weight:200 800}
*{box-sizing:border-box}
html{-webkit-print-color-adjust:exact;print-color-adjust:exact}
body{margin:0;font:400 9.6pt/1.5 Inter,sans-serif;color:#1E293B}
header{margin:0 0 8mm}
.logo{display:flex;align-items:center;justify-content:space-between;padding:0 0 6mm;font-size:9pt;color:#475569}
.logo img{height:15mm}
.band{padding:10mm 9mm 11mm;background:#0F172A;border-bottom:1.6mm solid #D97706;color:#CBD5E1}
h1{margin:0 0 3mm;font:700 26pt/1.12 Jakarta,sans-serif;letter-spacing:-.01em;color:#fff}
.band p{max-width:135mm;margin:0;font-size:11.5pt}
h2{margin:9mm 0 3mm;font:700 14.5pt/1.25 Jakarta,sans-serif;color:#0F172A;break-after:avoid}
h3{margin:0 0 1mm;font:700 11pt/1.3 Jakarta,sans-serif;color:#0F172A;break-after:avoid}
p{margin:0 0 2.5mm}
table{width:100%;border-collapse:collapse}
th,td{padding:1.55mm 2.5mm;border-bottom:.25mm solid #CBD5E1;text-align:left;vertical-align:top;font-weight:400}
thead th{background:#F1F5F9;font-size:8.6pt;font-weight:700;color:#334155;vertical-align:bottom}
tr{break-inside:avoid}
tbody th{font-weight:600;color:#0F172A}
.alloys tbody th{white-space:nowrap}
.alloys .fam th{padding-top:2.6mm;border-bottom:.5mm solid #D97706;font:700 11pt/1.3 Jakarta,sans-serif;break-after:avoid}
.fam{break-after:avoid}
.alloys :is(th,td){padding-top:1.1mm;padding-bottom:1.1mm}
.alloys{font-size:8.8pt;font-variant-numeric:tabular-nums}
.none{color:#64748B}
.sizes td,.sizes th{vertical-align:middle}
.sizes tbody th{width:52mm;font-size:10.5pt}
.pic{width:17mm}
svg{display:block;width:11mm;height:11mm}
.f{fill:#1E3A5F}.d{fill:#0F172A}.n{fill:none;stroke:#1E3A5F;stroke-width:3}.w{fill:none;stroke:#D97706;stroke-width:3}.l{fill:none;stroke:#fff;stroke-width:1}
.dims{display:flex;gap:4mm;margin:0;padding:0;list-style:none}
.dims li{flex:0 0 33mm}
.dims span{display:block;font-size:8.2pt;color:#475569}
h3.group{margin-top:4mm}
.two{display:grid;grid-template-columns:1fr 1fr;gap:0 10mm}
.three{display:grid;grid-template-columns:auto auto 1fr;gap:0 9mm;font-size:9.2pt;line-height:1.42}
.contact h2{margin-top:6mm}
.contact dd{margin-bottom:1.5mm}
ul,ol{margin:0;padding-left:5mm}
li{margin-bottom:1.2mm}
section{break-inside:avoid}
dl{margin:0}
dt{font-size:8.4pt;color:#475569}
dd{margin:0 0 2.2mm;font-weight:500;color:#0F172A}
.note{margin-top:3mm;font-size:8.6pt;color:#475569}
.facts{display:grid;grid-template-columns:repeat(4,1fr);gap:5mm;margin:0 0 7mm;padding:0;list-style:none}
.facts li{padding-left:3mm;border-left:.9mm solid #D97706}
.facts b{display:block;font:700 14pt/1.2 Jakarta,sans-serif;color:#0F172A}
.grid{display:grid;grid-template-columns:1fr 1fr;gap:5mm 10mm}
.break{break-before:page;margin-top:0}
.tight :is(th,td){padding-top:1.15mm;padding-bottom:1.15mm}
.tight svg{width:9mm;height:9mm}
.tight h2{margin-top:6mm}
.tight h2.break{margin-top:0}
.tight .band{padding:8mm 9mm 9mm}
.grades td{line-height:1.6}
.grades th{width:28mm}
'''.replace('ROOT', ROOT.as_uri())


def document(title, intro, body, label, style=''):
    return f'''<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><title>{e(title)} — EXOMET ALLOYS</title><style>{CSS}</style></head><body class="{style}">
<header><div class="logo"><img src="{ROOT.as_uri()}/exomet/logo-full.png" alt="EXOMET ALLOYS"><span>{e(label)}</span></div>
<div class="band"><h1>{e(title)}</h1><p>{e(intro)}</p></div></header>{body}</body></html>'''


def catalogue(group):
    body = f'<h2>Sizes</h2>{size_table(GROUPS[group])}<p class="note">Other sizes and cut lengths on request. We also cut, machine, bend and polish to your drawing.</p>{ORDER}'
    body += f'<h2 class="break">Alloys and standards</h2><p>The main standards for each alloy. A dash means the product is not listed for that alloy, so please ask.</p>{alloy_table(group)}'
    return document(TITLE[group], INTRO[group], body + CONTACT, 'Product catalogue 2026')


def brochure():
    grades = ''.join(f'<tr><th scope="row">{f}</th><td>{e(", ".join(a["name"].split(" ", 1)[1] for a in ALLOYS if a["family"] == f))}</td></tr>' for f in FAMILIES)
    everything = ''.join(f'<h3 class="group">{e(TITLE[g])}</h3>{size_table(forms)}' for g, forms in GROUPS.items())
    body = f'''<ul class="facts"><li><b>1992</b>In business since</li><li><b>85+</b>Alloy grades</li><li><b>50+</b>Countries served</li><li><b>1 kg</b>Smallest order</li></ul>
<h2>Who we are</h2>
<p>EXOMET ALLOYS is a supplier, stockist and exporter of nickel and other high-performance alloys in Mumbai, India. The company is run by {e(S["contact_person"])}. We forge parts in our own works at Vasai, near Mumbai, and import other products from mills in Europe and China.</p>
<p>Our main customers work in chemical processing, oil and gas, and aerospace and defence. Our quality system is ISO 9001:2015.</p>
<h2>What we do</h2><div class="grid">
<div><h3>Forging</h3><p>Flanges, rings, discs, shafts and parts to drawing, made with a drop hammer and CNC machines.</p></div>
<div><h3>Stock and supply</h3><p>Pipe, fittings, bar, sheet, plate, wire and welding products, plus fasteners, valves and gaskets.</p></div>
<div><h3>Cutting and machining</h3><p>We cut, machine, bend and polish material before dispatch, and work from your drawings.</p></div>
<div><h3>Other metals</h3><p>Stainless steel, duplex, titanium, copper-nickel, pure nickel, Nimonic, Nitronic and precision alloys.</p></div></div>
<h2>Alloy grades</h2><table class="grades"><tbody>{grades}</tbody></table>
<h2 class="break">Products and sizes</h2>{everything}'''
    return document('Nickel Alloys from Mumbai', 'Forging, stock and export of Monel, Inconel, Incoloy, Hastelloy and Stellite since 1992.', body + ORDER + CONTACT, 'Company brochure 2026', 'tight')


JS = '''
const { chromium } = require('playwright');
(async () => {
  const b = await chromium.launch(); const p = await b.newPage();
  for (const [src, pdf] of JSON.parse(process.argv[1])) {
    await p.goto('file://' + src); await p.evaluate(() => document.fonts.ready);
    await p.pdf({ path: pdf, format: 'A4', printBackground: true, displayHeaderFooter: true, headerTemplate: '<span></span>', tagged: true, outline: true,
      footerTemplate: '<div style="width:100%;padding:0 15mm;display:flex;justify-content:space-between;font:7.5pt Inter,sans-serif;color:#475569"><span>EXOMET ALLOYS &nbsp;|&nbsp; www.exometalloys.com &nbsp;|&nbsp; WhatsApp PHONE</span><span><span class="pageNumber"></span> / <span class="totalPages"></span></span></div>',
      margin: { top: '14mm', bottom: '14mm', left: '15mm', right: '15mm' } });
  }
  await b.close();
})();
'''.replace('PHONE', S['phone'])

if __name__ == '__main__':
    import json
    OUT.mkdir(parents=True, exist_ok=True)
    with tempfile.TemporaryDirectory() as tmp:
        jobs = []
        for name, page in [(f'Alloy-{g}-Catalog-EXOMET-ALLOYS', catalogue(g)) for g in GROUPS] + [('Company-Brochure-EXOMET-ALLOYS', brochure())]:
            src = Path(tmp) / f'{name}.html'
            src.write_text(page, 'utf-8')
            jobs.append([str(src), str(OUT / f'{name}.pdf')])
        subprocess.run(['node', '-e', JS, json.dumps(jobs)], check=True)
    print('Saved', len(jobs), 'files in', OUT)
