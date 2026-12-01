# Conv-028 : page d'attente « Bientôt » et arbre sans texte à fournir (01/12/2026)

## Objectif

Demande de Marwan du 01/12/2026, transmise par Maestro. Branche `feat/coming-soon` depuis `origin/main`.

1. Ne plus afficher sur l'accueil la section de l'arbre des applications tant que son titre et sa phrase restent « [À FOURNIR ».
2. Page « Bientôt » à la place de l'accueil : logo « noorwan. » au centre, point aux couleurs des sites du groupe, mot « Bientôt » qui tourne entre les langues.
3. Réglage `COMING_SOON` (vrai par défaut), autres pages joignables, noindex.
4. Tests et captures.

## Décisions

- **Arbre** : `provided()` (`app/i18n.php`) dit si un texte est fourni ; `tree.php` sort sans rien rendre tant que `home.tree_h` ou `home.tree_text` commence par « [À FOURNIR ». Code, dessin et clés gardés ; une fois les textes fournis, ils s'affichent sans surlignage.
- **Réglage** : `COMING_SOON` lu dans `app/bootstrap.php`, vrai si absent ou vide, faux seulement avec `false` (casse ignorée). Une variable d'environnement l'emporte sur `.env`, comme pour les autres réglages.
- **Page** : `public/index.php` rend `app/layout/coming-soon.php` et s'arrête. En-tête et pied communs avec `$bare = true` : en-tête sans fond ni trait, seulement langue, thème et lanceur des sites (ni Menu, ni logo, ni liens, ni « Connexion », ni volets du menu et de la connexion) ; pied réduit à la ligne légale (« © année Noorwan SARL », Mentions légales, Confidentialité, Cookies, « Gérer les cookies » si Tag Manager est réglé). Aucun lien vers les autres pages hors lanceur et pages légales. Bandeau des cookies et barre d'installation (ouverte d'elle-même, page `index`) inchangés.
- **Point du logo** : animation CSS de 16 s (chaque couleur tient, puis glisse) sur `--site-noorwan`, `--site-connect`, `--site-reserva`, `--site-inteek`. Clair : #0071E3, #248A3D, #0F6F66, #A85A00 (pastilles du lanceur). Sombre : teintes sombres des chartes, #2997FF (liens), #30D158 (vert de l'icône de Connect), #4FC2B2 (Oasis sombre), #F2A65A (ambre sombre), dans les deux blocs sombres. Jamais la couleur d'OnePay.
- **Mot** : `soon.word` dans `lang/*.php` (Bientôt, Coming soon, قريبًا), la langue de la page d'abord, les autres en `hidden` ; `site.js` fait tourner avec un fondu, un lecteur d'écran ne lit que le mot affiché. L'arabe garde `lang="ar" dir="rtl"` et IBM Plex Sans Arabic servie par le site, quelle que soit la langue de la page. Somali et afar non ajoutés : pas de traduction sûre (question ci-dessous).
- **Mouvement réduit** : animation et fondu seulement sous `prefers-reduced-motion: no-preference` ; `site.js` ne tourne pas et s'arrête si le réglage change en cours de visite. Sans JavaScript : le mot de la langue de la page.
- **Moteurs** : balise `<meta name="robots" content="noindex">` sur la page d'attente ; en production, `X-Robots-Tag: noindex` posé par `index.php` (hors production, la règle existante `noindex, nofollow` reste). Plan du site inchangé.
- **Titre d'onglet** : « Bientôt | Noorwan » (et traductions), description de l'accueil reprise : aucun texte inventé.

## Fait

- `app/i18n.php` (`provided()`), `app/layout/tree.php`, `app/bootstrap.php` (`COMING_SOON`, `coming_soon_words()`), `app/layout/coming-soon.php` (nouveau), `app/layout/header.php` et `footer.php` (`$bare`, `$bodyClass`, `$meta['noindex']`), `public/index.php`, `lang/{fr,en,ar}.php` (`soon`), `public/assets/css/site.css`, `public/assets/js/site.js`, `.env.example`, `docs/CONTENUS.md`, `CLAUDE.md`.
- `tests/run.sh` : lance lui-même deux serveurs intégrés de PHP (`COMING_SOON=false` pour l'accueil complet, `true` pour la page d'attente) et règle `COMING_SOON=false` pour les rendus en ligne de commande ; les contrôles de l'accueil portent sur l'accueil complet quel que soit le `.env`. Arbre : absent et aucun texte à fournir sur l'accueil ; ses contrôles de structure portent sur une copie du site aux textes remplis. Section 9 nouvelle : valeur du réglage, page dans les trois langues (titre, noindex, logo, mots et leur ordre, en-tête et pied réduits, aucun lien hors légales et lanceur, aucun style ni script en ligne, barre d'installation), accueil complet avec `false`, autres pages joignables, bandeau et « Gérer les cookies » avec Tag Manager, `X-Robots-Tag` en production, CSS (propriétés logiques, couleurs, mouvement réduit, police arabe), `site.js`. Vert : 1314 contrôles (MariaDB jetable port 3398, serveur port 8010).
- Captures 390, 768, 1440 px, clair et sombre, fr et ar, plus le lanceur ouvert, le bandeau des cookies et quatre instants de l'animation : `/home/claude/captures-noorwan-coming-soon/`.

## Reste

- VPS : rien à faire si la page d'attente doit s'afficher (vrai par défaut) ; `COMING_SOON=false` dans le `.env` du serveur pour revenir à l'accueil complet.
- Marwan : somali et afar ; titre et phrase de l'arbre ; texte de `nw_theme` sur la page Cookies (voir ci-dessous).

## Pièges

- La page Cookies (lien du pied de la page d'attente) affiche encore « [À COMPLÉTER] » pour `nw_theme`, dans les trois langues : texte légal à fournir, non inventé ici.
- Une variable remplacée par un `str.replace` qui touche aussi une ligne plus indentée : les deux blocs sombres doivent rester identiques (contrôle « couleurs sombres »).
- Les rendus en ligne de commande de `public/index.php` lisent le `.env` du dépôt : sans `COMING_SOON=false` exporté, ils rendent la page d'attente.
