# Conv-043, 27/12/2026 : la lettre du prochain service sur la page d'attente

Demande de Marwan du 26/12/2026 : « Sur noorwan.com rajoute à côté de Zayn et Connect un espace pour Reserva avec juste le r et son "." mais mettre connect en central ».

- Troisième capsule : « r. », le point à sa couleur, « Bientôt » dessous. Trait en pointillé, ni lien ni effet au survol.
- Ordre : Zayn, Connect, « r. ». Connect est au centre dès 768 px ; au téléphone, les trois l'une sous l'autre, Connect au milieu.
- Le nom du service n'est écrit nulle part dans ce qui est servi : `COMING_SOON_NEXT` (`app/bootstrap.php`) ne porte que la lettre, les classes et la couleur s'appellent `next`. Vider cette constante retire la capsule.
- Trois colonnes dès 768 px au lieu de deux dès 640 px : « connect. » n'y tient pas en dessous.
- Vu à 390, 768, 1280 et 1440 px, français, anglais et arabe, clair et sombre. `tests/run.sh` : tous les tests passent.
