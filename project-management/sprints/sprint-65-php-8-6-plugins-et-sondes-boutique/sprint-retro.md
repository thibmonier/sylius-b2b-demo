# Rétrospective du sprint 65

**Directive fondamentale** : « Quoi que nous découvrions, nous comprenons et croyons sincèrement que chacun a fait du mieux qu'il pouvait, compte tenu de ce qu'il savait à ce moment-là, de ses compétences et capacités, des ressources disponibles et de la situation. »

Entrée principale : [sprint-review.md](./sprint-review.md). Bilan du sprint :
- 19 points sur 19 engagés (capacité 15), exécutés du 2026-12-13 au 2026-12-14 ;
- 35 dépôts touchés : la démo, les 33 plugins (dont le plugin de santé pour trois stories) ;
- une release, platform-health v0.8.0, sur GO de Thibaut ;
- une remise à zéro de la production, sur GO de Thibaut ;
- une story redécoupée en cours de route (US-333 → US-334).

Format : ce qui a marché, ce qui a coûté, actions SMART (comme aux sprints 56 à 64).

## Suivi des actions du sprint 64

| ID | Appliquée ? | Preuve |
|----|-------------|--------|
| A-64-1 (`proof-check` avant chaque push, et bloquant sur PR) | Oui | Règle 45 (#288) ; #289 : rouge 49116811970, vert 49117584757. Mesure tenue : aucun run de `main` du sprint 65 rouge sur « Published proof is up to date » |
| A-64-2 (run planifié du 2026-12-12) | Oui | Vert dans les 33 plugins, US-331 close le 2026-12-13 (#287) |
| A-64-3 (Rector dans la CI des plugins) | En partie | Étape « Check Rector » dans 23 workflows ; les 10 dépôts où Rector change `src/` sont dans US-334, au backlog |

## Ce qui a bien marché

- **Deux workers en parallèle de la démo,** sans conflit : 33 PR `ci/php-8-6`, une par dépôt, et bulk-actions passée après US-322 comme prévu.
- **La règle d'arrêt d'US-333 a joué son rôle :** le relevé Rector de T-333-01 a montré 10 dépôts touchés dans `src/` avant toute PR. Le redécoupage s'est fait avant de commencer, pas au milieu.
- **Le plugin de santé, une PR à la fois :** US-320, US-300, US-301 et la release se sont enchaînées sans conflit sur `config/services.php` ni `translations/`.
- **A-64-1 a tenu :** plus aucune PR de la démo ne peut laisser `proof.json` en retard, et aucune ne l'a fait.
- **Les sondes ont trouvé de vrais écarts dès le premier relevé :** une image manquante sur un produit créé hors du catalogue CSV. C'est exactement ce pour quoi l'EPIC-22 existe.

## Ce qui a coûté

- **US-320 faite deux fois.** Cinq pourquoi :
  1. Pourquoi #30 a-t-elle été refaite ? Son rouge était fait d'erreurs (« option does not exist ») et non d'échecs d'assertion, et ses commits n'avaient pas les lignes d'attribution.
  2. Pourquoi le worker a-t-il produit ce rouge ? Il a écrit les tests avant toute déclaration de l'option : la commande refusait l'option avant d'atteindre une assertion.
  3. Pourquoi ne l'a-t-il pas vu ? Sa consigne disait « rouge vu en CI », sans dire « par échec d'assertion, l'API déclarée sans effet d'abord ». Les lignes d'attribution n'étaient pas dans la consigne non plus.
  4. Pourquoi la consigne était-elle incomplète ? Elle est réécrite à chaque lancement de worker, à partir de la mémoire de l'orchestrateur, sans gabarit.
  5. **Cause racine :** les règles 26 et 40 et les lignes d'attribution vivent dans le contexte de l'orchestrateur, pas dans un texte fixe donné à chaque worker.
- **Les nouvelles sondes lues sur la démo après le déploiement :** deux PR de plus (#293 rouge sur le nombre de sondes, puis #294) et une remise à zéro de production. Les sondes auraient pu être lancées sur les fixtures de la démo, dans Docker, avant le tag.
- **Une fixture tirée au hasard a cassé `main` de quick-order** alors que la PR était verte. C'est la deuxième fois (US-319 au sprint 63) qu'une fixture aléatoire de Sylius fait varier un résultat de test dans un plugin.
- **Une question posée deux fois à Thibaut** (clore US-333 sans le run planifié). La décision n'avait pas été écrite dans le suivi au moment où elle a été prise.
- **Engagement à 127 % tenu en deux jours :** la capacité de 15 points ne décrit plus le rythme réel (16 puis 19 points livrés).

## Actions (SMART), approuvées par Thibaut le 2026-12-14

| ID | Action | Responsable | Échéance | Mesure | Statut |
|----|--------|-------------|----------|--------|--------|
| A-65-1 | Écrire une consigne fixe de worker (fichier versionné dans la démo) : rouge par échec d'assertion avec l'API déclarée sans effet d'abord (règles 26 et 40), PHPStan, ECS, Rector en local, lignes d'attribution des commits et des PR. Chaque lancement de worker la cite ; l'orchestrateur lit le type d'échec du run rouge avant de l'annoncer | orchestrateur | planification du sprint 66 | aucune PR refaite au sprint 66 pour un rouge par erreur ou une attribution manquante | approuvée |
| A-65-2 | Avant le tag d'une version du plugin de santé qui ajoute des sondes : brancher la version candidate dans la démo en local (Docker, fixtures chargées), lancer `tmonier:health:check`, consigner les avertissements dans la PR de release et décider des suites avant le tag | orchestrateur | prochaine release du plugin de santé | aucune PR de correction de données après la montée de version dans la démo | approuvée |
| A-65-3 | Chaque décision de Thibaut est écrite dans les notes du sprint (`.bmad/sprint-status.yaml`) ou dans la mémoire dans le tour où elle est prise | orchestrateur | sprint 66 | aucune question reposée au sprint 66 | approuvée |

## ROTI

**5/5**, donné par Thibaut le 2026-12-14.
