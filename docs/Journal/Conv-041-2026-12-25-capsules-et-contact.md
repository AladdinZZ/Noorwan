# Conv-041, 25/12/2026 : capsules des produits et « Nous contacter »

Demandes de Marwan du 25/12/2026 : « il y a un double surlignage, ce n'est pas très beau […] quand on passe la souris sur la capsule, quelque chose arrive et fait comprendre qu'il faut cliquer dessus » ; « un bouton élégant Contact ou Nous contacter ».

- Le double trait venait de deux soulignements : celui de tout lien au survol et celui de la phrase. Plus aucun des deux.
- Chaque produit est une capsule. Au survol ou au clavier, elle se lève, son trait prend la couleur du produit, et « Ouvrir Zayn » arrive avec sa flèche. Sur un téléphone, « Ouvrir » est toujours montré. Rien ne bouge avec `prefers-reduced-motion`.
- « Nous contacter » sous les capsules, bouton à contour de la charte, vers la page Contact. Le pied reste réduit à la ligne légale (demande du 23/12).
- Vu à 390 et 1280 px, français et arabe, clair et sombre. `tests/run.sh` : tous les tests passent.
