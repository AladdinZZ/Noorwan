# Conv-029 : page d'attente nue, aperçu du site, espace Partenaires (01/12/2026)

## Objectif

Demandes de Marwan du 01/12/2026, transmises par Maestro. Branche `feat/attente-apercu-partenaire` depuis `origin/main` (demande n° 30 fusionnée).

1. Page d'attente plus nue : ni en-tête ni lanceur, les trois mots « Bientôt » ensemble, plus de rotation.
2. Ni « © Noorwan SARL » ni liens légaux sur la page d'attente (la société n'est pas encore créée) ; « Gérer les cookies » joignable autrement.
3. Aperçu du vrai site par une adresse secrète (`PREVIEW_TOKEN`).
4. Espace « Partenaires » et page du partenaire Abdoulkalek (kit fourni).
5. Tests et captures.

## Décisions

- **Page d'attente** : `$bare` ne rend plus ni `<header>`, ni volet, ni lien d'évitement ; le thème suit `nw_theme` (choisi sur un autre site Noorwan) ou l'appareil, sans bouton (theme-init.js gardé : c'est lui qui évite un flash). Les trois mots, la langue de la page d'abord, sur une ligne (vérifié à 360 et 390 px), un par ligne sous 360 px. Séparateur : trait décoratif `.soon-sep` (élément à part : une bordure logique sur le mot arabe se plaçait du mauvais côté). Rotation retirée de `site.js`. Point du logo inchangé (arrêté par `prefers-reduced-motion`).
- **Pied** : rien sans Tag Manager ; avec, un seul petit lien « Gérer les cookies » centré tout en bas (`.soon-foot`), sans texte légal. Le lien « En savoir plus » du bandeau des cookies reste (bandeau inchangé, demandé) et mène à la page Confidentialité, qui nomme Noorwan SARL.
- **Aperçu** : `preview_handle()` sur l'accueil seulement ; cookie `nw_preview` = `v1.<expiration>.<HMAC-SHA256>` (clé `APP_SECRET`, empreinte du jeton dans le message : changer `PREVIEW_TOKEN` ferme tous les aperçus). Jeton de moins de 24 caractères = aperçu fermé. Un faux jeton ne pose rien et renvoie aussi à l'accueil (303), sans autre indication. Accueil en aperçu : `noindex` (balise et en-tête), `Cache-Control: private, no-store` sur l'accueil tant que la page d'attente est active. Ligne « Aperçu » et « Quitter l'aperçu » en haut du contenu de toute page du site (pas de position fixe : ne gêne ni le bandeau des cookies ni la barre d'installation).
- **Partenaires** : `public/partenaires/<Nom>/` en fichiers (la casse est gardée ; `/partenaires/abdoulkalek/` renvoie en 301 par une règle de `public/partenaires/.htaccess` fondée sur `REQUEST_URI`, juste aussi sous MAMP ; sur le disque de macOS, insensible à la casse, un second dossier était impossible). Liste `/partenaires/` en PHP avec la feuille du site, `noindex`.
- **Page d'Abdoulkalek** : `index.php` (PHP pour la CSP du site, le nonce et le choix de cookies), `page.css` et `page.js` (contenu de `<style>` et `<script>` fournis, inchangé) ; les huit attributs `style` déplacés en règles à identifiant en fin de `page.css` (l'emportent comme l'attribut, cèdent comme lui aux `!important` du kit) ; `onclick` du menu remplacé par un écouteur. `hero.style.backgroundImage` du script reste permis (CSSOM, pas un style en ligne). Aucune CSP propre au dossier pour cette page : celle du site suffit, sans `unsafe-inline`.
- **Mesure sur la page partenaire** : oui, comme le site (Tag Manager seulement après accord) ; bandeau, volet « Choisir » et petit « Gérer les cookies » du site, stylés par `public/partenaires/consent.css` (règles de `site.css` limitées à `.nw-consent`, en clair) pour ne pas mêler les deux feuilles. `site.js` chargé pour le volet ; il n'enregistre plus le service worker sans manifeste (sinon un `sw.js` introuvable dans le dossier du partenaire). `consent.php` accepte le retour vers `partner_paths()`. Amorçage de Tag Manager sorti dans `app/layout/gtm.php`, partagé avec l'en-tête.
- **Carte de visite** : `carte-contact.html` reste un fichier fixe, sans script ni mesure ; feuille dans `carte-contact.css`, les trois images en base64 sorties dans `assets/` (logo réduit de 650 Ko à 162 Ko, 1100 px de large pour 440 affichés). CSP fermée (`script-src 'none'`) et en-têtes de sécurité par le `.htaccess` du dossier.
- **Fiche de contact** : `carte-contact.vcf` en `text/vcard; charset=utf-8`, `Content-Disposition: attachment` (`.htaccess`), lignes passées en CRLF (RFC 2426), `.gitattributes` `*.vcf -text`. Le lien « Ajouter à mes contacts » de la carte, en adresse absolue vers `www.noorwan.com`, devient relatif ; l'URL de la fiche passe à `https://noorwan.com/…` (le www renvoie en 301). Canonique de la page tirée de `APP_URL`.
- **Tirets cadratins** (règle du dépôt, test « Textes interdits ») : 73 dans la page, 10 dans le script, 1 dans la carte ; titres « Nom | Activité », virgule ailleurs (« Catalogue stores, page 01 », « Découvrez Abdoulkalek, Rideaux & Stores. »).
- **En-tête du partenaire au téléphone** : dans le kit, à 390 px, le logo recouvrait la langue et le bouton Partager (313 px de boutons pour 374 px). Correction ajoutée en fin de `page.css` : sous 520 px, « Ajouter à mes contacts » quitte l'en-tête (il reste dans la section Contact), le logo ne dépasse plus sa place.
- **Fichiers** : seuls les 77 fichiers appelés sont publiés (18 inutilisés écartés : variantes de logo, carte PNG, `aperçu-*.jpg`, `pdf-swatch-*`, `swatch-*`, `hero-bordeaux-salon.jpg`, `Abdoulkalek-contact.vcf`), ni `.DS_Store` ni `__MACOSX`. Une seule image dépassait 500 Ko : `hero-salon-recul.jpg`, 505 Ko recompressée en 309 Ko (qualité 84, PSNR 37,5 dB). Aucune métadonnée EXIF ni GPS. La vidéo (7,5 Mo) n'est pas touchée.

## Fait

- `app/layout/header.php`, `footer.php`, `coming-soon.php`, `consent.php`, `gtm.php` (nouveau) ; `app/bootstrap.php` (`preview_*()`, `require partners.php`) ; `app/partners.php` (nouveau) ; `public/index.php`, `public/consent.php` ; `public/assets/css/site.css`, `site.js` ; `lang/*.php` (`preview`, `partners`) ; `public/partenaires/` (liste, `consent.css`, `.htaccess`, dossier `Abdoulkalek/`) ; `tests/router.php` ; `.env.example` (`PREVIEW_TOKEN=`) ; `.gitattributes`.
- `tests/run.sh` : section 9 réécrite (trois mots, aucun en-tête, aucune mention, « Gérer les cookies » seul), section 10 (aperçu : bon et mauvais jetons, jeton court, cookie signé, Secure en https, cookie d'un autre jeton, retouché, expiré, `fin`, noindex et cache, bandeau sur les autres pages, rien avec `COMING_SOON=false`), section 11 (partenaires : liste noindex, 301 des minuscules, CSP du site, aucun style ni script en ligne, choix de cookies avec Tag Manager, retour de `consent.php`, `.vcf` et `.htaccess`, fichiers présents et utilisés, poids, aucun service tiers chargé). Recherche du tiret cadratin limitée aux fichiers texte (`-I`). Vert : 1348 contrôles (MariaDB jetable port 3398, serveur port 8010).
- Playwright (Chrome) 390 et 1440 px, clair et sombre : page d'attente (fr, ar, bandeau, bandeau fermé, « Gérer les cookies » qui rouvre le volet), aperçu (adresse sans jeton, accueil complet, sortie), page partenaire (bandeau, volet « Choisir », menu, galerie dépliée, arabe, page entière), carte, liste ; « Ajouter à mes contacts » téléchargé (`carte-contact.vcf`, `BEGIN:VCARD`, numéro) depuis la page et la carte ; aucun débordement ; aucune erreur de CSP. Captures : `/home/claude/captures-noorwan-partenaire/`.

## Reste

- VPS : `PREVIEW_TOKEN` à créer sur le serveur (`openssl rand -hex 24`), jamais dans une conversation. Vérifier sous Apache les règles des deux `.htaccess` (pas d'Apache dans le conteneur : seul le routeur des tests les reproduit).
- Marwan : visuel 2 du diaporama du partenaire manquant ; langues somali et amharique de la page ; mention légale à prévoir quand la société sera créée (voir le rapport de la session).

## Pièges

- Bordure logique sur un mot `dir="rtl"` : elle suit le sens du mot, pas celui de la ligne. D'où le trait en élément séparé.
- `Csrf::isValid` compare l'origine à `APP_URL` : un serveur de capture sur un autre port doit recevoir `APP_URL` au même port, sinon `consent.php` répond 400.
- Un test qui « retouche » une signature en remplaçant le dernier caractère par `0` passe une fois sur seize : changer le caractère selon sa valeur.
- Les fichiers fixes d'un sous-dossier ne passent pas par `bootstrap.php` : leurs en-têtes (CSP, type, téléchargement) vivent dans le `.htaccess` du dossier.
