# Conv-033 · 15/12/2026 · Édition hors du plan du site, Zayn dans la grille des sites

Branche : `fix/plan-du-site-et-zayn`, partie de `main` (la demande n° 36 « accueil-solutions » était fusionnée). Brief de Maestro.

## Décisions

- Décision de Marwan du 15/12/2026 : la page Édition sort du plan du site tant que la section `edition` est masquée
  (`HIDDEN_SECTIONS`). Règle générale : `sitemap_xml` saute toute page dont la clé est une section masquée ; la page
  reste joignable par son adresse. Retirer `edition` de la liste la remet dans le plan.
- Grille des sites selon M-161 : Zayn après OnePay, pour tous (noorwan.com n'a pas de session : jamais Maestro ni Atlas),
  `LAUNCHER_ZAYN_URL` (défaut https://zayn.noorwan.com, même règle https que les autres sites, M-124), pastille #C2412D,
  lettre « z », `?via=launcher`. Icône : `favicon.svg` de Zayn de la charte commune de Maestro
  (`annexes/chartes/charte-commune/icones/zayn/`), copiée sans retouche dans `public/images/sites/zayn.svg` (même
  fichier que chez Zayn, Reserva et Inteek). Libellé « Zayn » dans `lang/fr.php`, `en.php`, `ar.php`.
- `.env.example` : `LAUNCHER_ZAYN_URL`, et la phrase sur une adresse non https corrigée (adresse par défaut, aucun site
  masqué, M-124).

## Contrôles

- `tests/run.sh` (site servi par `php -S` avec `tests/router.php`, sans base MySQL) : 10 échecs, les mêmes que sur `main`,
  tous dus à l'absence de base (formulaire de contact, purge). Nouveaux contrôles : plan du site à 8 pages sans Édition,
  liste de la grille avec Zayn, adresse, pastille, `LAUNCHER_ZAYN_URL`, icône identique à la charte.
- Capture du volet de la grille à 390 px : `/home/claude/shots/noorwan-zayn/lanceur-390.png`.

## Reste

- La phrase de Zayn sur la page Solutions dit « de la 6e à la 9e année » ; Zayn 11.24 ouvre CM1 et CM2
  (sans cours encore) : texte de `docs/CONTENUS.md` à revoir par Marwan le moment venu.
