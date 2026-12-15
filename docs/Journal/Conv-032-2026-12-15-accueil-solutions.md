# Conv-032 : Édition masquée, solutions pour tous (15/12/2026)

Branche `feat/accueil-solutions`, brief de Maestro d'après les demandes de Marwan du 15/12/2026. À relire par Marwan avant fusion.

## Objectif

1. Masquer pour l'instant la section « Accompagnement et édition » et tout lien de navigation vers l'Édition.
2. Section des solutions : titre « Des logiciels pour tous », phrase d'introduction retirée, ordre Connect, Reserva, Inteek, Zayn, logos officiels en texte, Zayn ajoutée, bouton « Demander une présentation » pour Inteek.

## Constat

Sur `main`, l'accueil complet ne porte ni la section « Accompagnement et édition » ni la liste des solutions : la première est sur `/consulting`, la seconde sur `/solutions.php` (l'accueil n'a que le résumé « 02 Solutions », qui partage le titre). Les changements sont donc faits là où ces contenus vivent ; le titre change aussi sur l'accueil.

## Fait

- `HIDDEN_SECTIONS = ['edition']` et `section_hidden()` dans `app/bootstrap.php` : section de `/consulting` non rendue, Édition retirée du volet du menu, du pied de page (trois colonnes, `data-cols`) et des branches de l'arbre ; anciennes ancres de l'accueil vers le haut de `/consulting`. Page Édition joignable par son adresse, gardée dans le plan du site.
- `app/layout/products.php` : Connect, Reserva, Inteek, Zayn ; Noor retirée ; logo `.product-logo` (nom en minuscules, point à la couleur du site, `--site-zayn` #C2412D, #FF8A70 en sombre d'après la charte de Zayn), nom lisible par les lecteurs d'écran ; ligne Zayn sans illustration, centrée ; bouton Inteek vers le formulaire (univers Solutions).
- Chaînes : `home.sol_h` dans les trois langues, `home.sol_text` retirée, `home.products.zayn` (catégorie Éducation, texte d'après M-162).
- `tests/run.sh` : section masquée, réglage, page Édition joignable, titre (accueil et page), plus de phrase, ordre, logos, Zayn et son lien, bouton Inteek, ni Noor ni OnePay dans la page, pied de page à trois colonnes.
- `docs/CONTENUS.md`, `CLAUDE.md` mis à jour.

## Contrôles

- `tests/run.sh` (serveur intégré, sans base) : 1303 ok, mêmes 59 échecs que `main` dans le même environnement (base de données absente).
- Aperçu (COMING_SOON vrai, PREVIEW_TOKEN local) : accueil, Solutions, Consulting à 390, 768 et 1440 px, fr et ar, clair et sombre ; aucun débordement horizontal. Captures : `/home/claude/shots/noorwan-solutions/`.

## Reste

- Marwan : relire les textes de Zayn (arabe à relire), fusionner.
- La grille des sites de noorwan.com n'a pas encore Zayn (M-161), hors de ce brief.
- Arbre des applications : sans Zayn ni Édition tant qu'il n'est pas redessiné et que son titre manque.
