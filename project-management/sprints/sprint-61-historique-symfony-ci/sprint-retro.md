# Rétrospective du sprint 61

**Directive fondamentale** : « Quoi que nous découvrions, nous comprenons et croyons sincèrement que chacun a fait du mieux qu'il pouvait, compte tenu de ce qu'il savait à ce moment-là, de ses compétences et capacités, des ressources disponibles et de la situation. »

Entrée principale : [sprint-review.md](./sprint-review.md). Bilan du sprint :
- 11 points sur 11 « done » en deux jours (2026-11-28 → 2026-11-29) ;
- trois stories sur deux dépôts : plugin de santé et démo ;
- une release (santé v0.7.0), posée après la documentation ;
- CI de la démo ramenée de 20 minutes à environ 7 ; Symfony 8.2.0 et historique de 30 jours en production.

Format : ce qui a marché, ce qui a coûté, actions SMART (comme aux sprints 56 à 60).

## Suivi des actions du sprint 60

| ID | Appliquée ? | Preuve |
|----|-------------|--------|
| A-60-1 (rien poussé pendant le run du rouge ; vert et suivi groupés) | Oui | Aucun run annulé sur #26, #250, #251 et #252 : chaque push est parti après la fin du run précédent. Le vert et le suivi partent ensemble (`f94df41`, `8ea19fc`, `bf12c81`) |
| A-60-2 (un test ajouté a son commit rouge) | Oui, avec une réserve | Chaque test ajouté a son rouge poussé avant le correctif (`cc86a41`, `1023a13`, `1b4bbcf`, `2887c75`). Réserve : `cc86a41` (erreurs SQL) et `1023a13` (un échec PHPStan en plus) n'étaient pas des échecs d'assertion purs |
| A-60-3 (enquête bornée sur l'erreur de segmentation) | Oui | Non reproduit en 25 min (fixtures, `PlatformHealthDemoTest`, trois remises à zéro, mémoire limitée) ; limite et conduite écrites dans `docs/tests-locaux.md` |
| A-57-4 (relevé Railway) | En attente | Échéance au 2026-12-01, à la charge de Thibaut |

Les règles 35 à 37 (A-59-1 à A-59-3) ont aussi servi : `--dump-sql` de production écrit dans la fiche avant le premier test de T-309-05, aucun `IF NOT EXISTS` dans la démo, et un relevé `tmonier:health:check` après chaque déploiement (#250 sans changement de code, #251 à 10:00, #252 à 11:15 et 12:13).

## Ce qui a bien marché

- **La CI est trois fois plus rapide** : 20 minutes avant, 6 min 53 s puis 6 min 40 s après, avec une couverture fusionnée identique (93,19 %). Les stories suivantes en ont profité dès US-324.
- **Les règles 38 et 39 ont tenu dès leur première application** : aucun run annulé, aucun test sans rouge.
- **Un rouge voulu pour le contrôle « aucun test perdu »** (`2887c75`, 5 morceaux pour une matrice de 4) a prouvé que la garde échoue quand elle le doit.
- **Le relevé de production en lecture seule a joué son rôle** : il a confirmé Symfony 8.2.0, la migration au `preDeploy`, les 23 lignes et le battement `ok`. Le relevé de 11:15 avait annoncé le warning de battement avant 12:10, qui était attendu.
- **La limite du segfault est écrite plutôt que supposée** : la conduite à tenir (relancer une fois, redémarrer OrbStack, puis les pistes dans l'ordre) est dans `docs/tests-locaux.md`.
- **Décisions soumises à Thibaut et tranchées vite** : borne J-30, recette csrf écartée, deux stories de dette inscrites (US-325, US-326), redéploiement sur GO.

## Ce qui a coûté

- **Deux rouges pollués par autre chose qu'une assertion** : le premier rouge d'US-309 (erreurs SQL : migration squelette) et le rouge de #252 (PHPStan rouge sur le test). Cinq pourquoi :
  1. Pourquoi le rouge n'était-il pas lisible ? Il contenait des erreurs SQL et PHPStan, pas seulement l'assertion attendue.
  2. Pourquoi ? Le test et le squelette de production ont été poussés sans être passés par l'analyse locale (migration incomplète ; type du test non vérifié).
  3. Pourquoi sans contrôle local ? (hypothèse) La règle 26 dit ce qu'un rouge doit montrer en CI, pas ce qu'il faut passer en local avant de le pousser ; PHPStan et la migration complète n'étaient pas dans la liste.
  4. Pourquoi cela coûte-t-il ? Un rouge non valide force un second rouge (4 min pour le plugin) ; la règle 38 interdit de pousser pendant le run.
  5. **Cause racine** : aucune liste de contrôle avant le push du rouge (PHPStan, ECS, migration complète) ; la règle ne définit que ce qu'un rouge valide est.
- **Un rouge non voulu dans US-323** : un fichier de poids mal placé a fait échouer `ImageBudgetTest` (`1235f05`) ; un run de 7 minutes. Le découpage a aussi révélé la dépendance d'ordre de `PredictiveRhythmsFixtureTest` et `ReorderBlockStylingTest`.
- **Trois échecs sous Symfony 8.2** (`RegistrationApprovalDemoTest`) : attendus par la marge du sprint, mais deux commits de correction en plus (`e1b1990`, `bf96272`).
- **Une construction Railway en échec passager** : l'archive du plugin v0.7.0 était illisible pendant `composer install`. La production est restée sur l'ancien déploiement (sans impact), mais le redéploiement a attendu le GO de Thibaut.
- **Un worker qui renvoyait son rapport en boucle** (US-309) : arrêté à la main ; du temps de pilotage perdu, sans critère d'arrêt écrit dans la consigne.
- **Quota de l'API GitHub épuisé une fois** : attente du reset.
- **Un test instable ailleurs** (`sylius-b2b-mcp-plugin`, run planifié) : détecté, inscrit en US-326, non traité.

## Actions (SMART)

Toutes **approuvées** par Thibaut le 2026-11-29 ; à appliquer dès le sprint 62.

| ID | Action | Responsable | Échéance | Mesure | Statut |
|----|--------|-------------|----------|--------|--------|
| A-61-1 | Avant de pousser un rouge, passer PHPStan, ECS et la migration complète en local (ou en CI allégée) : le commit rouge ne doit contenir que des échecs d'assertion. À ajouter à la consigne des workers comme précision de la règle 26 | orchestrateur | consigne du sprint 62 | aucun rouge du sprint 62 avec une erreur SQL, PHPStan ou ECS dans son run | approuvée |
| A-61-2 | Échec de construction Railway : relancer le déploiement une fois si `composer install` signale une archive illisible, puis prévenir Thibaut dans la PR de suivi ; sans GO préalable, aucune autre écriture en production | orchestrateur, avec l'accord de Thibaut | consigne du sprint 62 | tout échec de construction du sprint 62 a une relance tracée dans la PR de suivi, et le délai entre l'échec et la reprise est noté | approuvée |
| A-61-3 | Un worker qui renvoie deux fois de suite le même rapport est arrêté, sa sortie gardée, et sa tâche reprise par l'orchestrateur ; le seuil est écrit dans la consigne | orchestrateur | consigne du sprint 62 | aucun worker du sprint 62 ne dépasse deux rapports identiques | approuvée |

## ROTI

**5/5** (Thibaut, 2026-11-29). Actions A-61-1 à A-61-3 approuvées ; à planifier au sprint 62.
