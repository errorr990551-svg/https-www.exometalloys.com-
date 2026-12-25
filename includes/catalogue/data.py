"""Read alloy names, numbers, standards and sizes from the website's own product pages."""
import html
import json
import re
import subprocess
from pathlib import Path

ROOT = Path(__file__).resolve().parents[2]
FAMILIES = ['Monel', 'Inconel', 'Incoloy', 'Hastelloy', 'Stellite']
GROUPS = {
    'Pipes': [('seamless-pipe-tube', 'Seamless pipe and tube'), ('welded-pipe-tube', 'Welded pipe and tube'), ('capillary-tube', 'Capillary tube'), ('coil-tube', 'Coil tube'), ('thick-walled-pipe', 'Thick-walled pipe')],
    'Fittings': [('elbow', 'Elbow'), ('flange', 'Flange'), ('reducer', 'Reducer'), ('tee', 'Tee'), ('pipe-cap', 'Pipe cap')],
    'Bars': [('round-bar-rod', 'Round bar and rod'), ('flat-bar', 'Flat bar'), ('square-bar', 'Square bar'), ('hexagon-bar', 'Hexagon bar')],
    'Sheets': [('sheet', 'Sheet'), ('plate', 'Plate'), ('coil', 'Coil'), ('strip', 'Strip')],
    'Wires': [('wire', 'Wire'), ('wire-rod', 'Wire rod'), ('filler-metal', 'Filler metal'), ('welding-electrode', 'Welding electrode')],
}


def text(fragment):
    return re.sub(r'\s+', ' ', html.unescape(re.sub(r'<[^>]+>', ' ', fragment))).strip()


def read(slug):
    path = ROOT / f'{slug}.php'
    return path.read_text('utf-8', errors='replace') if path.exists() else None


def standards(page):
    """Standards listed on a product page, in page order."""
    start = page.find('id="standard-page"')
    if start < 0:
        return []
    block = page[start:page.find('</section>', start)]
    block = re.sub(r'(?s)<p.*', '', block[block.find('</h2>'):])
    return re.findall(r'(?:ASTM|ASME|AWS|AMS|SAE|ISO|DIN|EN|BS|MSS|GB)[ /A-Z]*[A-Z]?[\d.]+[A-Z]*\d*', text(block))


def alloys():
    """One entry per grade: name, family, address, UNS and W.Nr. numbers, and the first standards for each product."""
    index = (ROOT / 'index.md').read_text('utf-8')
    out = []
    for name, slug in re.findall(r'\[([^\]]+)\]\(https://www\.exometalloys\.com/([a-z0-9-]+)\)', index):
        family = name.split()[0]
        if family not in FAMILIES or '-' not in slug:
            continue
        head = text(re.search(r'(?s)<title>(.*?)</title>', read(slug))[1]) + ' ' + text(read(slug))[:3000]
        uns = re.search(r'UNS ([A-Z]\d{5})', head)
        wnr = re.search(r'<div>\s*W\.? ?Nr\.? ?(\d\.\d{4})', read(slug)) or re.search(r'W\.? ?Nr\.? ?(\d\.\d{4})', head)
        products = {}
        for forms in GROUPS.values():
            for form, _ in forms:
                page = read(f'{slug}-{form}')
                if page:
                    products[form] = standards(page)
        out.append({'name': name, 'family': family, 'slug': slug, 'uns': uns and uns[1], 'wnr': wnr and wnr[1], 'products': products})
    return out


def settings():
    code = f"require '{ROOT}/includes/db.php'; echo json_encode(EX_SETTINGS);"
    return json.loads(subprocess.run(['php', '-r', code], capture_output=True, text=True, check=True).stdout)
