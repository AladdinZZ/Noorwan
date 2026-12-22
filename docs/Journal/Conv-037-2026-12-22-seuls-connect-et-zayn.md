# Conv-037 · 22/12/2026 · Connect et Zayn seulement

Branche : `fix/seuls-connect-et-zayn` (depuis `main`). Décision de Marwan du 22/12/2026 : seuls Zayn et Connect sont présentés sur noorwan.com, tout le reste est confidentiel.

## Ce qui a été fait

- `app/bootstrap.php` : `VISIBLE_PRODUCTS` et `product_visible()`, seule liste lue par `products.php` et `launcher_sites()` ; `HIDDEN_SECTIONS` reçoit `soon` (produits à venir) ; `TREE_APPS` et `tree_apps()` retirés.
- Retirés de `public/` : icônes des sites masqués, illustration de l'IA du groupe, variables et règles de couleur, commentaires de `site.css` et `site.js`.
- Arbre des applications supprimé (gabarit, styles, chaînes, tests) : jamais affiché, dessiné pour des produits masqués.
- Page d'attente : trois couleurs au lieu de quatre, même rythme (4 s par couleur, cycle de 12 s).
- `lang/*.php` : deux phrases coupées (voir `docs/CONTENUS.md`) ; les autres textes des produits masqués restent, jamais rendus.
- `tests/run.sh`, section 2 sexdecies : aucune page, dans les trois langues, ni aucun fichier texte de `public/` (nom ou contenu) ne nomme un autre produit ; réglages tout activés et adresses de `.env` compris.

## Pièges

- Un produit peut fuir par une image : la capture de Connect prise le 20/12/2026 porte « entrez sur Reserva, Inteek et les autres sites ». Les tests ne lisent pas les images.
- Hors de ce dépôt : la présentation de Connect (`compte.noorwan.com`) et les lanceurs des autres sites nomment toujours les produits masqués, et noorwan.com y mène.
