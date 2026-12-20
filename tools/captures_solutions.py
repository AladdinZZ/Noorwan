#!/usr/bin/env python3
"""Captures d'écran des applications de la page Solutions (demande de Marwan du 20/12/2026).

De vraies captures des pages publiques de chaque site, jamais une illustration ni une image générée. Format téléphone
(390 × 844, densité 2), en WebP, deux largeurs : public/assets/img/ecrans/<clé>-390.webp et <clé>-780.webp, lues par
app_screen() (app/bootstrap.php). Une capture manquante laisse la bande du produit avec son texte seul.

Prérequis (MAC) : python3 -m pip install playwright pillow && python3 -m playwright install chromium
Lancer depuis la racine du dépôt : python3 tools/captures_solutions.py [--url clé=adresse] [--only clé]

Le choix commun des cookies (nw_consent, v1.a0.m0 : tout refusé) est posé avant la visite pour que le bandeau ne cache pas
la page ; aucun identifiant, aucune connexion. Une page qui demande une connexion ou répond autrement que 200 n'est pas
capturée : le script le dit et passe à la suivante.
"""

import argparse
import io
import sys
from pathlib import Path
from urllib.parse import urlparse

from PIL import Image
from playwright.sync_api import sync_playwright

# Pages publiques seulement. Reserva : page d'exemple du salon (établissement inventé, aucune donnée personnelle).
PAGES = {
    'connect': 'https://compte.noorwan.com/?lang=fr',
    'reserva': 'https://dev.reserva.noorwan.com/dj/book/exemple-salon?lang=fr',
    'inteek': 'https://dev.inteek.noorwan.com/?lang=fr',
    'zayn': 'https://zayn.noorwan.com/?lang=fr',
}
OUT = Path(__file__).resolve().parent.parent / 'public' / 'assets' / 'img' / 'ecrans'
WIDTH, HEIGHT = 390, 844
LOGIN_WORDS = ('/login', '/enter', '/connexion', 'oauth', 'authorize')


def capture(browser, key: str, url: str) -> bool:
    host = urlparse(url).hostname or ''
    context = browser.new_context(viewport={'width': WIDTH, 'height': HEIGHT}, device_scale_factor=2, is_mobile=True,
                                  has_touch=True, locale='fr-FR', color_scheme='light')
    domain = '.noorwan.com' if host.endswith('noorwan.com') else host
    context.add_cookies([{'name': 'nw_consent', 'value': 'v1.a0.m0', 'domain': domain, 'path': '/'}])
    page = context.new_page()
    try:
        response = page.goto(url, wait_until='networkidle', timeout=45000)
    except Exception as error:  # site injoignable : rien n'est contourné
        print(f'{key} : injoignable ({error.__class__.__name__})', file=sys.stderr)
        context.close()
        return False
    status = response.status if response else 0
    if status != 200 or any(word in urlparse(page.url).path.lower() for word in LOGIN_WORDS):
        print(f'{key} : non capturé (réponse {status}, adresse finale {page.url})', file=sys.stderr)
        context.close()
        return False
    page.wait_for_timeout(800)
    png = page.screenshot(full_page=False)
    context.close()
    image = Image.open(io.BytesIO(png)).convert('RGB')
    OUT.mkdir(parents=True, exist_ok=True)
    image.resize((WIDTH * 2, HEIGHT * 2), Image.LANCZOS).save(OUT / f'{key}-780.webp', 'WEBP', quality=80, method=6)
    image.resize((WIDTH, HEIGHT), Image.LANCZOS).save(OUT / f'{key}-390.webp', 'WEBP', quality=82, method=6)
    print(f'{key} : capturé depuis {page.url}')
    return True


def main() -> int:
    parser = argparse.ArgumentParser(description=__doc__.splitlines()[0])
    parser.add_argument('--url', action='append', default=[], help='clé=adresse, pour remplacer une page')
    parser.add_argument('--only', action='append', default=[], help='clé à capturer seulement')
    args = parser.parse_args()
    pages = dict(PAGES)
    for item in args.url:
        key, _, url = item.partition('=')
        if key not in PAGES or not url:
            parser.error(f'--url {item} : clé inconnue ou adresse vide')
        pages[key] = url
    keys = args.only or list(pages)
    with sync_playwright() as playwright:
        browser = playwright.chromium.launch()
        done = [key for key in keys if capture(browser, key, pages[key])]
        browser.close()
    print(f'{len(done)} capture(s) sur {len(keys)} dans {OUT}')
    return 0 if len(done) == len(keys) else 1


if __name__ == '__main__':
    sys.exit(main())
