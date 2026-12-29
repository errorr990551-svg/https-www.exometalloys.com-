"""Read alloy names, numbers and standards from the website's own data (includes/grades.php and includes/products.php)."""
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


def php(code):
    out = subprocess.run(['php', '-r', f"require '{ROOT}/includes/alloy-pages.php'; echo json_encode({code});"], capture_output=True, text=True, check=True)
    return json.loads(out.stdout)


def alloys():
    """One entry per grade: name, family, address, UNS and W.Nr. numbers, and the standards for each product."""
    names, data, products = php('[ex_grades(), ex_grade_data(), ex_product_data()]')
    out = []
    for slug, (name, family) in names.items():
        grade = data[slug]
        listed = {}
        for form, product in products.items():
            if 'standards' in product:
                codes = [code for code, links in product['standards'] if f'"/{slug}"' in links]
            else:
                codes = [grade['standards'][f] for f in product['forms'] if f in grade['standards']]
            if codes:
                listed[form] = re.split(r', | and | or ', re.sub(r' \([^)]*\)', '', ', '.join(dict.fromkeys(codes))))
        out.append({'name': name, 'family': family, 'slug': slug, 'uns': grade['uns'], 'wnr': grade['wnr'], 'products': listed})
    return out


def settings():
    code = f"require '{ROOT}/includes/db.php'; echo json_encode(EX_SETTINGS);"
    return json.loads(subprocess.run(['php', '-r', code], capture_output=True, text=True, check=True).stdout)
