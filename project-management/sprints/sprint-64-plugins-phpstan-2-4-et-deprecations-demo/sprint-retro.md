# Rétrospective du sprint 64

**Directive fondamentale** : « Quoi que nous découvrions, nous comprenons et croyons sincèrement que chacun a fait du mieux qu'il pouvait, compte tenu de ce qu'il savait à ce moment-là, de ses compétences et capacités, des ressources disponibles et de la situation. »

Entrée principale : [sprint-review.md](./sprint-review.md). Bilan du sprint :
- 11 points sur 16 engagés, exécutés du 2026-12-10 au 2026-12-11 ; US-331 (5 points) attend le run planifié du 2026-12-12 ;
- 17 dépôts touchés : la démo et 16 plugins ;
- cinq releases de plugins, sur GO de Thibaut ;
- une montée de PHP en production (8.5 → 8.6) sans aucune correction de code ;
- une story ajoutée en cours de route (US-313), livrée.

Format : ce qui a marché, ce qui a coûté, actions SMART (comme aux sprints 56 à 63).

## Suivi des actions du sprint 63

| ID | Appliquée ? | Preuve |
|----|-------------|--------|
| A-63-1 (Rector en local avant chaque push, règle 44) | Oui | Aucun run de PR du sprint en échec sur Rector, PHPStan ou ECS. Les cinq rouges voulus de la démo (48520111932, 48547538250, 48749570860, 48756281067, 48761357043) n'échouent que dans les morceaux PHPUnit |
| A-63-2 (correctif Debian absent de l'image signalé par la veille) | Oui | #278 : rouge 48547538250 ; lancement manuel du 2026-12-11 (run 48733719356), issue [#280](https://github.com/thibmonier/sylius-b2b-demo/issues/280) avec la section « Correctifs Debian de l'image » |
| A-63-3 (étape en échec et date du premier rouge des plugins) | Livrée, mesure en attente | #282 : rouge 48749570860. La mesure prévue (issue de la semaine 51 ou 52) ne pourra être lue que si un plugin est rouge ; aucun ne l'est le 2026-12-11 |

## Ce qui a bien marché

- **La bascule seule, poussée d'abord :** #283 ne changeait que l'image, la CI et la plateforme Composer. La suite complète est passée en PHP 8.6 dès ce commit ; T-313-03 n'a eu aucune correction à faire.
- **La mesure avant la décision :** le relevé T-313-01 (digest, ZTS, extensions, `composer why-not`) et les mesures de l'ADR-0013 rejouées en 8.5 et 8.6 donnent à l'ADR-0022 des chiffres, pas une impression.
- **A-63-1 a tenu :** aucun run perdu sur Rector, PHPStan ou ECS, ni dans la démo ni dans les 16 PR d'US-331.
- **Les plugins traités en parallèle de la démo,** avec au plus deux workers qui testent en même temps et une PR par dépôt pour US-331 et US-315 ensemble.
- **`compat-refresh` a confirmé le changement des matrices :** le retrait de Symfony 6.4 dans 13 plugins y apparaît, ce qui permet de le vérifier d'un coup d'œil.
- **Une PR de la démo à la fois**, tenu sur les 11 PR du sprint (#275 à #285, hors #280 qui est une issue).

## Ce qui a coûté

- **`main` rouge toute une nuit après #278.** Cinq pourquoi :
  1. Pourquoi `main` était-il rouge (run 48673452566) ? L'étape « Published proof is up to date » a échoué.
  2. Pourquoi ? #278 ajoutait deux fichiers `*Test.php` sans `proof.json` rafraîchi (publié 372, réel 374 ; règle 34).
  3. Pourquoi la CI de la PR ne l'a-t-elle pas arrêtée ? Sur une PR, l'étape `proof-check` est informative (`continue-on-error`, US-168) : l'écart va dans le résumé du job, et le run reste vert (48670042254). Seul `main` bloque.
  4. Pourquoi l'écart n'a-t-il pas été lu ? La vérification locale d'avant-push (règles 31 et 44) nomme PHPStan, ECS et Rector, qui tournent dans Docker. `bin/proof-check` tourne sur l'hôte et ne figure dans aucune liste ; le résumé de job n'est lu que quand un run est rouge.
  5. **Cause racine :** le seul contrôle qui bloque `main` sans bloquer la PR n'est rattaché à aucune étape obligatoire avant la fusion. Il a été rendu informatif sur PR quand plusieurs PR parallèles se disputaient `proof.json` ; la démo travaille aujourd'hui une PR à la fois.
- **Une série de mesures perdue :** `bench.sh` tombait sur le limiteur `DEMO_RATE_LIMIT_SHOP` (réponses 429). Une demi-heure de mesures écartée. Le piège est maintenant écrit dans la méthode de l'ADR-0013 ; rien de plus à faire.
- **Rector est absent de la CI des plugins** (constat de T-331-01 et T-315-02). La règle 44 ne vaut donc que pour la démo : dans les plugins, Rector a été lancé à la main sur deux dépôts seulement (dpp, facturx).
- **Une story qui déborde du sprint pour une raison de calendrier :** US-331 ne peut être close que par le run planifié, comme US-326 au sprint 62 (A-62-1).
- **Tests locaux de la démo en PHP 8.5, CI en 8.6 :** il n'existe pas d'image `sylius-php:8.6-alpine`. Un écart de comportement propre à 8.6 ne se verrait qu'en CI.

## Actions (SMART), approuvées par Thibaut le 2026-12-11

| ID | Action | Responsable | Échéance | Mesure | Statut |
|----|--------|-------------|----------|--------|--------|
| A-64-1 | Vérification d'avant-push de la démo : `php bin/proof-check` sur l'hôte, code de sortie lu, après chaque rebase et avant chaque push, en plus de PHPStan, ECS et Rector (extension des règles 31 et 34) | orchestrateur | consigne du sprint 65 | aucun run de `main` du sprint 65 rouge sur « Published proof is up to date » | approuvée, consigne du sprint 65. Choix de Thibaut : les deux, `proof-check` sur l'hôte avant chaque push **et** l'étape rendue bloquante sur PR (tâche du sprint 65, rouge vu en CI avant le correctif) |
| A-64-2 | Lire le run planifié des plugins du 2026-12-12 : vert dans les 16 dépôts → T-331-04 et US-331 « done » ; sinon, l'issue de veille donne l'étape et la date (A-63-3), et la correction passe en tête du sprint 65 | orchestrateur | 2026-12-12 | US-331 « done », ou une tâche du sprint 65 qui cite l'étape en échec | faite le 2026-12-13 : run planifié du 2026-12-12 vert dans les 33 plugins, US-331 close |
| A-64-3 | Ajouter l'étape `rector process --dry-run` à la CI des plugins dans les PR d'US-333, qui touchent déjà le workflow des 33 dépôts (matrice PHP 8.6) ; rouge vu en CI là où Rector trouve quelque chose | orchestrateur | sprint où US-333 est planifiée | les 33 workflows de plugins lancent Rector ; la règle 44 vaut pour tous les plugins | approuvée, dans le périmètre d'US-333 |

## ROTI

**5/5**, donné par Thibaut le 2026-12-11.

## Suite donnée à l'issue de veille #280

La partie PHP 8.6 est traitée (US-313) et Symfony 8.2.1 est monté (#281). Restent six montées dans la démo : `phpstan/phpstan-doctrine` 2.1.9 et les cinq releases de plugins du 2026-12-11 (digital-product-passport v0.4.1, facturx v1.2.2, order-hold v1.0.1, purchase-approval v1.5.1, trade-credit v1.2.1). L'issue reste ouverte jusqu'à leur montée.
