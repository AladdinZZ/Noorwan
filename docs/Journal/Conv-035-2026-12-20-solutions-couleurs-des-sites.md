# Conv-035 · 20/12/2026 · Solutions aux couleurs des sites

Branche : `feat/solutions-couleurs-des-sites` (depuis `main`). Demande de Marwan du 20/12/2026, brief de Maestro : sur la page Solutions, la présentation de chaque application prend la charte de son site, notamment sa couleur, avec des visuels Canva.

## Ce qui a été fait

- `app/layout/products.php` : chaque ligne porte `product-row-<clé>` (connect, reserva, inteek, zayn).
- `public/assets/css/site.css` : variables `--card-<clé>`, `--card-<clé>-on`, `--card-<clé>-text` dans `:root` et dans les deux blocs sombres (identiques) ; la ligne devient une carte : fond doux (8 % de la couleur sur `--paper`), trait de 6 px en haut, coins de 28 px, catégorie et « En savoir plus » à la couleur, bouton d'Inteek à la couleur (texte blanc en clair, noir en sombre sauf Connect). Marges intérieures 48 × 24 px au téléphone, 72 × 56 px dès 834 px ; 24 px entre les cartes. Propriétés logiques seulement.
- Couleurs et sources : Connect `--nw-site` #0071E3 dans ses deux thèmes et `--link` #0066CC / #2997FF (compte-noorwan, `resources/css/app.css`) ; Reserva #0F6F66 / #4FC2B2 (`--nw-site`, `--nw-site-dark`) ; Inteek #A85A00 / #F2A65A (idem) ; Zayn #C2412D / #FF8A70, texte #FFFFFF / #000000 (`--nw-on-site`, dépôt qalam).
- Contrastes AA calculés : texte à la couleur sur le fond doux, en clair Connect 5,0, Reserva 5,4, Inteek 4,6, Zayn 4,6 ; en sombre 5,3, 6,8, 7,3, 6,5. Texte sur la couleur : blanc 4,7 (Connect), 6,0, 5,1, 5,1 en clair ; noir 9,7, 10,4, 9,1 en sombre. Texte gris de la carte au moins 5,7.
- `tests/run.sh` : contrôle des classes des cartes et des couleurs dans la feuille.
- Captures (fr, ar ; clair et sombre ; 390, 768, 1440 px) dans `/home/claude/shots/solutions-couleurs/`.

## Visuels Canva

- Quatre images demandées (sans texte, ni marque, ni visage) : le service a répondu « Your credit usage is cooling down » pour Connect, Reserva et Inteek, deux fois.
- Celle de Zayn a été faite (média Canva `MAHeQdlJQXo`, bureau d'enfant, tablette, mains seulement), mais seule une vignette de 200 px est récupérable par les outils : aucune adresse de téléchargement en pleine taille. Rien n'a été contourné ; aucune image posée.

## Contrôles

- `tests/run.sh` avec `BASE_URL=http://127.0.0.1:8000` (conteneur sans MySQL ni `.env`) : 62 échecs, exactement les mêmes que sur `main` (base absente, réglages de production, bandeau des cookies sans `GTM_ID`) ; le nouveau contrôle passe en fr, en, ar.

## Ce qui reste

- Visuels : réessayer Canva quand le crédit revient, ou exporter l'image de Zayn depuis Canva (MAC) et la déposer.
- Relecture visuelle de Marwan.
