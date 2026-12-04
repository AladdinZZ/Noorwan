# Conv-030 : connexion vers l'écran « Entrer » de Connect (04/12/2026)

## Objectif

Depuis le 04/12/2026, `https://compte.noorwan.com/` montre à un visiteur une présentation de Connect ; l'écran
« Entrer » est à `/enter` (route `login` de Connect, langue par `?lang=`). Les liens de noorwan.com qui menaient à la
racine du Compte doivent viser `/enter` dans la langue de la page.

## Ce qui a été fait

- `account_url()` : `COMPTE_URL/enter?lang=xx` (« Continuer avec Noorwan » des deux volets, « J'ai déjà un compte »).
- `account_signup_url()`, nouveau : `COMPTE_URL/enter?create=1&lang=xx` (« Créer mon compte », en haut et en bas de
  /connect), comme le bouton « Créer un compte » de la présentation de Connect.
- `tests/run.sh` : liens vers `/enter` et `/enter?create=1` dans les trois langues, aucun lien vers la racine du Compte
  hors du lanceur. Suite complète verte en local (serveur intégré de PHP, MariaDB).

## Décisions

- Le lanceur et « Mon compte Connect » gardent `/home` (accueil du compte, qui mène à l'entrée pour un visiteur).
- `COMPTE_LINK_ENABLED` inchangé : tant qu'il vaut `false`, aucun lien vers le Compte.

## Reste

- Marwan : relire et fusionner ; rien à changer dans le `.env` du serveur.
