# Conv-042, 25/12/2026 : pages juridiques et Contact avec l'en-tête et le pied réduits

Demande de Marwan du 25/12/2026 : « Quand je clique sur un des liens du footer de noorwan.com, je tombe sur des pages avec un header avec ce qu'on ne veut pas faire apparaître », et de même pour le pied de page.

- Tant que la page d'attente est en place (`COMING_SOON`, hors aperçu), toutes les pages sont réduites : `site_reduced()`, seule règle, lue par l'en-tête, le pied, la page Contact et le plan du site.
- En-tête : le logo seul, qui ramène à l'accueil, puis la langue, le thème et la grille des sites. Pied : « © 2027 Noorwan SARL », Mentions légales, Confidentialité, Cookies.
- Page Contact : « Nous contacter », une phrase sur Zayn et Connect, plus de liste « Consulting, Solutions, Édition » (la demande est classée « Autre » dans la base).
- Textes juridiques : plus de livres, d'Amazon ni d'univers ; la section du cookie du thème, restée « [À COMPLÉTER] », est écrite dans les trois langues ; date de mise à jour au 25/12/2026.
- Consulting, Solutions, Édition et Connect restent ouverts par leur adresse, hors des moteurs et du plan du site. L'aperçu et `COMING_SOON=false` rendent tout comme avant.
- Vu à 390 et 1280 px, français et arabe, clair et sombre. `tests/run.sh` : tous les tests passent (ceux du futur site lisent maintenant le site complet).

Reste : textes arabes nouveaux à relire (cookie du thème, phrase de la page Contact).
