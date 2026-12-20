# Sprint 67 — Spike sécurité des transactions, veille des versions fiable, plugins à jour et publiés sur la Marketplace

**Durée** : 2027-04-29 → 2027-05-13. C'est le créneau prévisionnel, comme pour les sprints 54 à 66. L'exécution réelle commence le 2026-12-20.
**Capacité** : 15 points + tâches techniques
**Engagement** : **14 points (4 stories), soit 93 % de la capacité**, + 6 tâches techniques. Périmètre choisi par Thibaut le 2026-12-20.

## Sprint Goal

Le spike de l'EPIC-24 tranche ce qu'il faut construire contre la fraude, la veille hebdomadaire dit la vérité sur les images Docker, les versions des plugins et les contournements en attente, un audit quotidien voit les nouveaux avis sur `main`, et chaque plugin éligible est publié sur la Marketplace Sylius.

## Stories

| ID | Titre | Dépôt | Points | MoSCoW |
|----|-------|-------|--------|--------|
| [US-336](../../backlog/user-stories/US-336.md) | Spike sécurité des transactions | démo (analyse) | 3 | Must |
| [US-335](../../backlog/user-stories/US-335.md) | Veille : la section « Images Docker » lit les images réellement utilisées | démo | 3 | Should |
| [US-348](../../backlog/user-stories/US-348.md) | Page des plugins : versions de Packagist, retard visible | démo | 3 | Should |
| [US-349](../../backlog/user-stories/US-349.md) | Marketplace Sylius : plugins éligibles publiés | Marketplace, démo (docs) | 5 | Should |

## Décisions de cadrage (2026-12-20)

1. **Périmètre** : US-336, US-335, US-348 et US-349, choisies par Thibaut le 2026-12-20, 14 points sur 15. L'order-risk (US-337) commence au sprint 68, avec les réponses du spike.
2. **Actions de la rétro du sprint 66** (ROTI 5) :
   - A-66-1 devient T-TECH-67-03 : audit de dépendances et scan d'image chaque jour sur `main` ;
   - A-66-2 devient T-TECH-67-04 : section « Contournements en attente » dans la veille ;
   - A-66-3 devient T-TECH-67-02 : consigne des workers en version 3 (faite à la planification).
3. **T-TECH-66-04 reportée**, toujours bloquée par [Sylius/Sylius#19442](https://github.com/Sylius/Sylius/issues/19442).
4. **US-348** : le rattrapage des versions a été fait par T-TECH-66-03 le 2026-12-20 ; T-348-01 vérifie la page en production.
5. **US-349** : la publication est une action publique, faite depuis le compte de Thibaut, après son GO sur la liste et les textes.

## Découpage

| Tâche | Story | Type | Contenu | Heures |
|-------|-------|------|---------|--------|
| T-336-01 à 04 | US-336 | DOC | [US-336-tasks.md](tasks/US-336-tasks.md) | 6 h |
| T-335-01 à 03 | US-335 | TEST, BE, DOC | [US-335-tasks.md](tasks/US-335-tasks.md) | 5 h |
| T-348-01 à 03 | US-348 | OPS, BE, DOC | [US-348-tasks.md](tasks/US-348-tasks.md) | 4,5 h |
| T-349-01 à 04 | US-349 | DOC, OPS | [US-349-tasks.md](tasks/US-349-tasks.md) | 8 h |
| T-TECH-67-01 | — | OPS | Sprint 66 clos, `current_sprint` passe à 67, sprint 67 planifié, fiche US-336 écrite | 1 h |
| T-TECH-67-02 | — | DOC | **A-66-3** : consigne des workers en version 3 (PostgreSQL et PHPStan avec le PHP le plus bas avant le premier push d'un test non unitaire) | 0,5 h |
| T-TECH-67-03 | — | OPS | **A-66-1** : workflow quotidien sur `main` (`composer audit`, `bin/audit-js-dependencies`, Trivy CRITICAL de l'image), issue ouverte ou mise à jour s'il est rouge ; actions figées, zizmor vert, essai par déclenchement manuel | 3 h |
| T-TECH-67-04 | — | BE, TEST | **A-66-2** : section « Contournements en attente » de la veille (chaque `conflict` de `composer.json` et chaque contournement, avec l'état de son issue amont) ; rouge vu en CI d'abord | 3 h |
| T-TECH-66-04 | — | OPS | Reportée, bloquée : retirer l'exclusion d'API Platform 5.1 quand Sylius corrige #19442 | 0,5 h |
| T-TECH-67-05 | — | OPS | **Dernière tâche** : `compat-refresh` puis `proof-refresh` relus, CI de `main` suivie, relevé `tmonier:health:check` après le dernier déploiement | 1 h |

**Total** : 32,5 h, dont 2,5 h faites à la planification : T-TECH-67-01, T-TECH-67-02 et T-336-01.

## Actions de Thibaut (hors capacité)

- **Fusion des PR** de la démo.
- **Réponses aux questions du spike** (EPIC-24, questions 1 à 5).
- **GO de la liste et des textes Marketplace**, puis publication depuis son compte (ou par Claude in Chrome à sa demande).

## Contrainte d'exécution

- **Workers** : chaque lancement cite `project-management/worker-brief.md` version 3. Au plus 2 workers lancent des tests en même temps.
- **Démo, une PR à la fois** (pas de PR empilées). US-335, US-348 et T-TECH-67-04 touchent toutes `src/Demo/Stack/VersionsReport.php` ; dans cet ordre :
  1. cette planification ;
  2. T-TECH-67-03 (workflow quotidien) ;
  3. US-335 ;
  4. US-348 ;
  5. T-TECH-67-04 ;
  6. US-349 (documentation) et le rapport du spike, au fil de l'eau ;
  7. T-TECH-67-05.
- **US-336** n'écrit pas de code : le relevé avance en parallèle ; son rapport entre par sa propre PR quand la file de la démo est libre.
- Le lock est écrit avec Composer 2.10.3. On n'ignore aucun avis de l'audit Composer.

## Ordre d'exécution

```mermaid
graph LR
    P[planification] --> D[T-TECH-67-03 audit quotidien]
    D --> V1[US-335 images Docker]
    V1 --> V2[US-348 versions Packagist]
    V2 --> V3[T-TECH-67-04 contournements]
    P --> S1[US-336 relevé]
    S1 --> S2[US-336 rapport et décisions]
    P --> M1[US-349 relevé et classement]
    M1 --> M2[brouillons relus]
    M2 --> M3[publication sur GO]
    V3 --> F[T-TECH-67-05 relevé et preuve]
    S2 --> F
    M3 --> F
```

## Portes

- **Avant de commencer** : `main` de la démo est vert (run 50643987641 de #313, 2026-12-20).
- **Les règles 26 et 31 à 45 s'appliquent comme au sprint 66**, notamment :
  - le rouge vient d'un échec d'assertion vu en CI, et rien n'est poussé pendant son run ;
  - une ligne de test par scénario ;
  - `proof.json` est rafraîchi quand un test est ajouté ;
  - PHPStan, ECS, Rector et `proof-check` passent en local avant chaque push.
- **Interdits sans Thibaut** : aucune publication sur la Marketplace sans son GO, aucune écriture en production sans son GO. Les fusions restent à Thibaut.
