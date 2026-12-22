# Conv-038 · 22/12/2026 · Accueil en une page

Branche : `feat/accueil-une-page` (repartie de `fix/seuls-connect-et-zayn`). Demande de Marwan du 20/12/2026, d'après une page proposée par Gemini ; périmètre réduit à Connect et Zayn le 22/12/2026.

## Ce qui a été fait

- Gabarit `.band` commun à toutes les sections de l'accueil et aux bandes de Solutions ; anciens styles `.universe`, `.shape`, `.product-row-inner` retirés.
- `products.php` rendu aussi sur l'accueil ; bouton plein pour Zayn, lien pour Connect. Au téléphone, le texte vient avant la capture (avant : après).
- `contact-form.php` extrait de `contact.php`, posé en bas de l'accueil ; erreurs et confirmation restent sur la page Contact.
- Menu par ancres sur l'accueil ; le retour arrière ne rouvre plus le volet après une ancre.
- Écarts à la charte commune corrigés : marge de 20 px au téléphone (16), contenu de 1080 px (1120), coins de 20 et 24 px des visuels (28), ombre portée du téléphone, pastille « Bientôt » de `/connect` en tirets (fond doux).
- Images du manifeste refaites d'après le nouvel accueil.
- Ajouts demandés par Maestro : commentaire de travail de `/connect` plus servi, « Prendre un rendez-vous » remplacé, contrôle de mise en ligne (`deploy.yml`) qui accepte `noindex` sur l'accueil seulement quand la page d'attente est servie et contrôle `/solutions.php`.
- Zayn « de la 4e année à la 3e » et texte de remplacement de l'image de Solutions corrigé, dans les trois langues.

## Page de Gemini

- Repris : tout sur une page, ancres dans le menu, texte et visuel côte à côte.
- Écarté : styles et scripts en ligne, dessins abstraits, rond du site de paiement, « intelligence artificielle », « En savoir plus » vers le contact, bouton `mailto:`, traductions différentes des nôtres.
- Aucune phrase française nouvelle dans sa page.

## Écarts laissés

- Photos sous le texte en tête de Consulting, Solutions et Contact (la charte commune l'évite) : hors de l'accueil.

## Contrôles

- `tests/run.sh` vert ; parcours Chrome : ancres, retour arrière, envoi du formulaire depuis l'accueil, envoi vide, ancienne ancre `#edition`.
- Vues fr et ar, clair et sombre, 390, 768 et 1440 px : aucun débordement.
