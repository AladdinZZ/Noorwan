# Conv-034 · 16/12/2026 · Zayn, du CM1 à la 3e

Branche : `fix/zayn-du-cm1-a-la-3e` (depuis `main`). Décision de Marwan du 15/12/2026, brief de Maestro : Zayn ouvre le CM1 et le CM2, la phrase de la page Solutions dit « du CM1 à la 3e » au lieu de « de la 6e à la 9e année ».

## Ce qui a été fait

- `docs/CONTENUS.md` d'abord (texte et traductions de la ligne Zayn, décision notée), puis `lang/fr.php`, `en.php`, `ar.php` et l'attendu de `tests/run.sh`.
  - FR : « L'école en ligne, du CM1 à la 3e, pour les élèves de Djibouti. »
  - EN : « The online school, from CM1 to 3e, for pupils in Djibouti. »
  - AR : « المدرسة الإلكترونية، من الرابعة ابتدائي (CM1) إلى السنة الثالثة (3e)، لتلاميذ جيبوتي. » (noms des classes de Zayn en arabe).
  - « du collège » (« middle school », « للتعليم المتوسط ») retiré : le CM1 et le CM2 sont de l'école primaire.
- Contrôles : `tests/run.sh` a les mêmes échecs que `main` (429 lignes d'échec dans les deux, base MySQL absente du conteneur), seules les heures des messages de purge diffèrent. Rendu vérifié à part : `solutions.php` en fr, en, ar donne la nouvelle phrase ; captures à 390 px dans `/home/claude/shots/noorwan-zayn-cm/`.

## Ce qui reste

- Relire la phrase arabe.
