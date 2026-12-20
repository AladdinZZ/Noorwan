# Conv-036 · 20/12/2026 · Solutions pleine largeur et vraies captures

Branche : `feat/solutions-pleine-largeur` (depuis `main`, après la fusion de Conv-035). Demande de Marwan du 20/12/2026 sur la page Solutions : la présentation prend toute la largeur de l'écran, et les visuels ne sont pas des illustrations.

## Ce qui a été fait

- `app/layout/products.php` : chaque produit est une bande pleine largeur (`article.product-row`, classe `product-row-<clé>` gardée), contenu dans `.product-row-inner` (1200 px au plus) ; plus d'illustration ni de miroir ; visuel par `app_screen()`.
- `app/bootstrap.php` : `app_screen(clé)` rend la capture dans un cadre de téléphone (`.phone`) avec `srcset` 390w et 780w, `sizes`, `width` et `height` lus sur le fichier, texte de remplacement traduit, chargement différé ; chaîne vide tant qu'une des deux largeurs manque (la bande garde son texte seul, aucune place vide). Dossier `SCREEN_SHOT_DIR` (défaut `public/assets/img/ecrans`), réglable par les tests.
- `public/assets/css/site.css` : bandes de bord à bord, mêmes couleurs et contrastes que Conv-035 (fond doux 8 %, trait de 6 px, catégorie, lien, bouton) ; au téléphone, capture au-dessus du texte ; dès 900 px (au lieu de 834), deux colonnes 5/7, capture côté début puis côté fin en alternance par l'ordre de la grille ; cadre de téléphone en CSS (bord #1D1D1F, coins de 44 px, écran 390/844, anneau `--line-2` pour le thème sombre). Propriétés logiques seulement.
- `lang/*.php` : `solutions.screen_alt` (fr, en, ar ; l'arabe est à relire). Aucun autre texte.
- `reserva.svg`, `inteek.svg` et leurs versions sombres retirés (plus utilisés).
- `tools/captures_solutions.py` : captures Playwright au format téléphone (390 × 844, densité 2), cookie commun `nw_consent` refusé posé avant la visite pour que le bandeau ne cache pas la page, aucune connexion ; refuse une page qui ne répond pas 200 ou qui mène à un écran d'entrée ; écrit les deux WebP. Pages : `compte.noorwan.com/` (présentation de Connect), `dev.reserva.noorwan.com/dj/book/exemple-salon` (page d'exemple, établissement inventé), `dev.inteek.noorwan.com/`, `zayn.noorwan.com/`.
- `tests/run.sh` : contrôles d'illustration remplacés (aucune illustration ni miroir sur Solutions, bandes sans capture en texte seul), alternance à 900 px, pleine largeur, rendu avec des images d'essai unies (quatre téléphones, `srcset`, alt traduit, dimensions ; une seule largeur déposée : texte seul) ; contrôle des couleurs gardé.

## Captures

- Aucune n'a pu être prise : depuis ce conteneur, les quatre sites (et noorwan.com) sont refusés par le proxy réseau de la session (HTTP 403, hôtes non autorisés). Rien n'a été contourné ; la place est prête.
- À faire (MAC) : `python3 -m pip install playwright pillow && python3 -m playwright install chromium`, puis `python3 tools/captures_solutions.py` depuis la racine, relire les images, commiter `public/assets/img/ecrans/`. Si le site de développement de Reserva ou d'Inteek demande le mot de passe Apache, le script le dit et passe : le mieux est alors d'autoriser ces hôtes pour la session et de relancer ici.

## Contrôles

- `tests/run.sh` avec `BASE_URL=http://127.0.0.1:8000` : 62 échecs, les mêmes que sur `main` (base absente, réglages de production, bandeau des cookies sans `GTM_ID`).
- Rendu (fr, ar ; clair, sombre ; 390, 768, 1440 px) sans capture et avec des images grises d'essai non versionnées : `/home/claude/shots/solutions-pleine-largeur/`. Bandes de la largeur exacte de la fenêtre, aucun défilement horizontal.

## Ce qui reste

- Prendre et déposer les quatre captures, puis relecture visuelle de Marwan.
- Relire l'arabe des textes de remplacement.
