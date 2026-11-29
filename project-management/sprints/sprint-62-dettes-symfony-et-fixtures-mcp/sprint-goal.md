# Sprint 62 — Dépréciations amont de Symfony 8.2 et fixtures stables du plugin MCP

**Durée** : 2027-02-18 → 2027-03-04. C'est le créneau prévisionnel, comme pour les sprints 54 à 61 ; l'exécution réelle commence le 2026-11-29.
**Capacité** : 15 points + tâches techniques
**Engagement** : **4 points (2 stories), soit 27 % de la capacité** + 3 tâches techniques (deux faites à la planification). Sprint court de dette, sur demande de Thibaut du 2026-11-29 (« Traite les ») ; les stories d'EPIC-22 restent au backlog.

## Sprint Goal

Chaque dépréciation de Symfony 8.2 qui vient d'une dépendance a sa source amont et sa version de correction, et un rouge de la CI planifiée de `sylius-b2b-mcp-plugin` signale de nouveau une vraie régression.

## Stories

| ID | Titre | Dépôt | Points | MoSCoW |
|----|-------|-------|--------|--------|
| [US-325](../../backlog/user-stories/US-325.md) | Dette : dépréciations de Symfony 8.2 venues des dépendances (`sylius/resource-bundle`, `api-platform/metadata`) | `sylius-b2b-demo` | 2 | Should |
| [US-326](../../backlog/user-stories/US-326.md) | Dette : test instable de `sylius-b2b-mcp-plugin` sous postgres:17 (e-mail en double dans les fixtures) | `sylius-b2b-mcp-plugin` | 2 | Should |

## Décisions de cadrage (2026-11-29)

1. **Périmètre** : US-325 et US-326 (4 points), demande de Thibaut du 2026-11-29.
2. **Actions A-61-1 à A-61-3 approuvées** (ROTI du sprint 61 : 5) : règles 40 à 42 ci-dessous.
3. **A-57-4** (relevé Railway par service, 2026-12-01) reste une action de Thibaut : l'orchestrateur ne lance jamais `railway usage`.

## Décisions en cours de sprint

| Date | Décision | Par |
|------|----------|-----|

## Découpage

| Tâche | Story | Type | Contenu | Heures |
|-------|-------|------|---------|--------|
| T-325-01 à 03 | US-325 | DOC, OPS, TEST | [US-325-tasks.md](tasks/US-325-tasks.md) | 5 h |
| T-326-01 à 02 | US-326 | TEST | [US-326-tasks.md](tasks/US-326-tasks.md) | 6 h |
| T-TECH-62-01 | — | OPS | Sprint 61 clos (ROTI 5, A-61 approuvées), `current_sprint` 62, sprint 62 planifié | 1 h |
| T-TECH-62-02 | — | DOC | **A-61-1 à A-61-3** : règles 40, 41 et 42 de la consigne des workers | 0,5 h |
| T-TECH-62-03 | — | OPS | **Dernière tâche** : `compat-refresh` puis `proof-refresh` relus ; CI de `main` suivie ; relevé `tmonier:health:check` après déploiement si la démo a changé de code ou de lock | 1 h |

**Total** : 13,5 h, dont 1,5 h faites à la planification (T-TECH-62-01, T-TECH-62-02).

## Actions de Thibaut (hors capacité)

- **A-57-4, 2026-12-01** : relevé Railway par service.
- **GO d'une release** de `sylius-b2b-mcp-plugin` si le correctif d'US-326 touche du code livré (un correctif limité aux tests n'en demande pas).

## Contrainte d'exécution

- **Plugin MCP** : US-326 seule dans ce dépôt, en parallèle de la démo dès le début.
- **Démo, une PR à la fois** (pas de PR empilées) : cette planification, puis US-325, puis T-TECH-62-03.
- US-325 ne corrige pas le code d'une dépendance ; une version amont n'est prise que si elle est compatible avec Sylius 2.3, lock écrit avec Composer 2.10.3.

## Ordre d'exécution

```mermaid
graph LR
    P[planification] --> S325[US-325 dépréciations amont]
    S325 --> T03[T-TECH-62-03 relevé et preuve]
    S326[US-326 fixtures MCP, enquête 4 h] --> T03
```

## Portes

- `main` de la démo et du plugin MCP verts avant de commencer, et **suivis après chaque fusion** (règle 32).
- **Rouge valide = échec d'assertion vu en CI dans le run du SHA poussé, suites unitaire et non unitaire** (règle 26), démo comprise.
- Une ligne de test par ligne des tableaux de cas (règle 33).
- Une PR de la démo qui ajoute ou retire un fichier `*Test.php` embarque `proof.json` rafraîchi (règle 34).
- `--dump-sql` de production avant une story de schéma, pas de `IF NOT EXISTS` sans test de la table préexistante (règles 35 et 36).
- Après chaque déploiement de la démo : relevé `tmonier:health:check --format=json` noté dans la PR de suivi (règle 37).
- Rien n'est poussé pendant que le run du rouge tourne ; le vert et les commits de suivi sont regroupés en un seul push quand c'est possible (règle 38).
- Tout test ajouté, y compris une garde de configuration, a son commit rouge poussé avant le correctif (règle 39).
- **Avant de pousser un rouge, PHPStan, ECS et la migration complète passent en local dans Docker : le run du rouge ne montre que des échecs d'assertion, aucune erreur SQL, PHPStan ou ECS** (règle 40, A-61-1).
- **Un échec de construction Railway où `composer install` signale une archive illisible (« is not a zip archive ») est relancé une fois sans GO, puis tracé dans la PR de suivi avec le délai entre l'échec et la reprise ; toute autre écriture en production demande le GO de Thibaut** (règle 41, A-61-2).
- **Un worker qui renvoie deux fois de suite le même rapport est arrêté, sa sortie gardée, et sa tâche reprise par l'orchestrateur** (règle 42, A-61-3).
- Aucun tag sans GO de Thibaut ; fusions par Thibaut ; Packagist par Thibaut ; aucune écriture en production sans GO.
