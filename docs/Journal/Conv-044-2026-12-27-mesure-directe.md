# Conv-044, 27/12/2026 : mesure d'audience directe, vraies adresses

Demandes de Marwan du 27/12/2026 (20 h 28) : refaire tous les outils Google avec `noorwan.group@gmail.com`, sans Tag Manager ; « pas de "dev." dans le sans "dev." », même dans les grilles.

- **Google Analytics est appelé directement (M-338).** L'identifiant (`G-…`) se colle dans Maestro, « Configuration », « Google » : le site le lit dans le fichier que Maestro écrit sur le serveur (`group_analytics_id()`). `GTM_ID` n'est plus lu. Tant que Maestro n'a pas d'identifiant : ni bandeau, ni « Gérer les cookies », ni script.
- Une seule porte, `nwMeasure()` (`app/layout/analytics.php`) : appelée par la page quand le choix est déjà connu, par `site.js` quand la personne vient d'accepter. Cookies de 13 mois, aucun signal de publicité, adresse de la page sans ses paramètres sauf la campagne d'un lien (`utm_*`), provenance réduite au nom du site d'avant.
- Page Cookies : « Google Analytics » seul. Confidentialité : « le site d'où vous venez » au lieu de « la page d'origine ». Trois langues, mises à jour au 27 décembre 2026.
- Grille des sites : vraies adresses dans le code pour les sites masqués aussi (M-337). Rien ne change à l'écran : seuls Connect et Zayn sont montrés.

## Contrôles
- `tests/run.sh` : 1402 contrôles, tous passent.
- Chrome, accueil d'attente (français 390 px, arabe 1280 px sombre), page d'un partenaire, page Cookies : aucun appel à Google avant l'accord ; après « Tout accepter », un seul script (`gtag/js`) et une page vue, sans les paramètres de l'adresse ; aucune erreur.

## Après la fusion
Rien sur le serveur. `GTM_ID` peut rester dans le `.env` : il n'est plus lu. Le bandeau des cookies disparaît jusqu'à ce que Marwan colle l'identifiant dans Maestro.
