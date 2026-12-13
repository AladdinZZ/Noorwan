# Conv-031 : battement et onde du point du logo (13/12/2026)

## Objectif

Demande de Marwan : « à chaque changement de couleur, une onde, chaque changement comme un battement de cœur ».

## Ce qui change de couleur

Un seul élément du site : le point du logo « noorwan. » de la page d'attente (`app/layout/coming-soon.php`,
`.soon-dot`), qui passe en 16 s par les couleurs de Noorwan, Connect, Reserva et Inteek (`@keyframes soon-dot`). Le
point du logo de l'en-tête des autres pages garde une seule couleur ; rien d'autre ne change de couleur (CSS et JS relus).

## Ce qui a été fait

- `soon-dot` : mêmes couleurs, mêmes durées de tenue et de glissement, décalées pour que chaque glissement finisse à
  15 %, 40 %, 65 % et 90 % du cycle (aucun battement au chargement de la page).
- `soon-beat` (même cycle de 16 s) : le point bat en deux temps, un coup net (x 1,28) puis un plus doux (x 1,16), 0,7 s
  en tout, autour du centre du point.
- `soon-ring` sur `.soon-dot::after` (même cycle) : un anneau fin de la nouvelle couleur part du point, s'élargit
  jusqu'à 0,9 em et s'efface en 1,4 s ; invisible au repos, `pointer-events: none`, contenu vide (rien lu).
- Tout dans `public/assets/css/site.css`, sous `prefers-reduced-motion: no-preference` : aucun script, aucune
  bibliothèque, rien d'envoyé ni de gardé. Avec mouvement réduit, aucune animation (le point garde la couleur du logo,
  comme avant). Version de la feuille : date du fichier (`?v=`), automatique.
- `tests/run.sh` : contrôle du battement, de l'anneau, de `pointer-events: none` et de ses couleurs (jamais OnePay).

## Contrôles

- Mise en page inchangée (capture figée comparée à main : seuls les pixels du point diffèrent).
- Centre de l'anneau mesuré à moins de 0,02 em du centre du point (390 et 1440 px, Chrome sans tête).
- Aucun débordement horizontal à 320 et 390 px, en français et en arabe ; mouvement réduit : aucune animation.
- `tests/run.sh` : mêmes échecs que sur main (environnement : pas de MAMP ni d'accès à la base ici), tous les
  contrôles de la page d'attente verts sauf celui avec Tag Manager, déjà en échec sur main ici.
- Captures : `/home/claude/shots/noorwan-onde/` (suites clair et sombre à 390 px, arabe, 1440 px).

## Reste

- Marwan : regarder l'effet sur téléphone (le centre du point dépend un peu de la police de l'appareil), relire et
  fusionner. Rien à changer sur le serveur.
