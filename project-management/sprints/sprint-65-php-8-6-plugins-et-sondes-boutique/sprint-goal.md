# Sprint 65 — PHP 8.6 et Rector dans la CI des plugins, sondes de boutique du plugin de santé

**Durée** : 2027-04-01 → 2027-04-15. C'est le créneau prévisionnel, comme pour les sprints 54 à 64. L'exécution réelle commence le 2026-12-13.
**Capacité** : 15 points + tâches techniques
**Engagement** : **19 points (5 stories), soit 127 % de la capacité**, + 6 tâches techniques, dont deux faites à la planification. Périmètre choisi par Thibaut le 2026-12-13, engagé en entier (« Tout engager »), comme les 107 % du sprint 64.

## Sprint Goal

La CI des 33 plugins prouve PHP 8.6 et lance Rector, le plugin de santé contrôle la configuration de la boutique et le catalogue et gagne `--fail-on`, et aucune PR de la démo ne peut plus laisser `proof.json` en retard.

## Stories

| ID | Titre | Dépôt | Points | MoSCoW |
|----|-------|-------|--------|--------|
| [US-333](../../backlog/user-stories/US-333.md) | Plugins : PHP 8.6 dans la matrice de CI, et Rector (A-64-3) | 33 plugins | 5 | Should |
| [US-322](../../backlog/user-stories/US-322.md) | Dette : tests de bulk-actions qui s'ignorent selon les fixtures | `sylius-bulk-actions-plugin` | 2 | Should |
| [US-320](../../backlog/user-stories/US-320.md) | `tmonier:health:check --fail-on=warning\|critical` | `sylius-platform-health-plugin` | 2 | Could |
| [US-300](../../backlog/user-stories/US-300.md) | Sondes de configuration de boutique | `sylius-platform-health-plugin` | 5 | Must |
| [US-301](../../backlog/user-stories/US-301.md) | Sondes de catalogue | `sylius-platform-health-plugin` | 5 | Must |

## Décisions de cadrage (2026-12-13)

1. **Périmètre** : US-333 et les actions de la rétro du sprint 64 (socle décidé le 2026-12-11), plus US-322, US-320, US-300 et US-301, choisies par Thibaut le 2026-12-13. 19 points sur 15, tous engagés.
2. **Actions A-64-1 à A-64-3**, approuvées le 2026-12-11 (ROTI du sprint 64 : 5) :
   - A-64-1 devient la règle 45 ci-dessous (proof-check sur l'hôte) et la tâche T-TECH-65-03 (étape bloquante sur PR) ;
   - A-64-2 est faite : US-331 close le 2026-12-13 ;
   - A-64-3 entre dans US-333 : étape « Check Rector » dans les workflows des plugins.
3. **Question 4 de l'EPIC-22 tranchée** : un résultat agrégé par sonde, identifiant stable, détail par canal, lien vers la grille filtrée. Les sondes de catalogue restent dans la catégorie `shop`, sans nouvelle catégorie.
4. **US-322 élargie à points constants** aux trois sauts d'`AdminOrderBulkActionsTest`, couverts par sa DoD ; au-delà de 2 points mesurés, redécoupage avec Thibaut.
5. **US-333 : relevé corrigé** (31 dépôts en 8.2, 2 en 8.3/8.4, 10 avec une ligne 8.5). Règle d'arrêt inchangée : au-delà de 3 dépôts à corriger, redécoupage avec Thibaut.
6. **Issue #280** : les 6 montées encore dues entrent en T-TECH-65-04 ; l'issue n'est close qu'après relecture complète.
7. **Hors sprint** : US-327 attend toujours les secrets Dependency-Track.

## Découpage

| Tâche | Story | Type | Contenu | Heures |
|-------|-------|------|---------|--------|
| T-333-01 à 05 | US-333 | OPS, BE | [US-333-tasks.md](tasks/US-333-tasks.md) | 15,5 h |
| T-322-01 à 03 | US-322 | TEST, OPS | [US-322-tasks.md](tasks/US-322-tasks.md) | 6 h |
| T-320-01 à 02 | US-320 | TEST, BE | [US-320-tasks.md](tasks/US-320-tasks.md) | 4 h |
| T-300-01 à 04 | US-300 | DOC, BE, TEST | [US-300-tasks.md](tasks/US-300-tasks.md) | 12,5 h |
| T-301-01 à 04 | US-301 | DOC, BE, TEST | [US-301-tasks.md](tasks/US-301-tasks.md) | 11 h |
| T-TECH-65-01 | — | OPS | Sprint 64 clos, `current_sprint` passe à 65, sprint 65 planifié | 1 h |
| T-TECH-65-02 | — | DOC | **A-64-1** : règle 45 (proof-check sur l'hôte avant chaque push et après chaque rebase) | 0,5 h |
| T-TECH-65-03 | — | TEST | **A-64-1** : l'étape « Published proof is up to date » du job `quality` (`ci.yaml`) devient bloquante sur PR. `tests/Unit/Bin/ProofCheckTest.php` inversé d'abord, rouge vu en CI (règles 26 et 39), puis le workflow ; le job `proof` (portée docs, A-58-2) reste informatif | 2 h |
| T-TECH-65-04 | — | OPS | **#280** : phpstan-doctrine 2.1.9, dpp v0.4.1, facturx v1.2.2, order-hold v1.0.1, purchase-approval v1.5.1, trade-credit v1.2.1 (`composer update`, aucune contrainte à élargir) ; lock écrit avec Composer 2.10.3, audit sans avis ignoré | 1,5 h |
| T-TECH-65-05 | — | OPS | Plugin de santé v0.8.0 dans la démo (après le GO du tag) : contrainte `^0.7` → `^0.8` ; relevé du health check en production avec les nouvelles sondes | 2 h |
| T-TECH-65-06 | — | OPS | **Dernière tâche** : `compat-refresh` puis `proof-refresh` relus, CI de `main` suivie, relevé `tmonier:health:check` après le dernier déploiement | 1 h |

**Total** : 57 h, dont 1,5 h faites à la planification (T-TECH-65-01 et T-TECH-65-02).

## Actions de Thibaut (hors capacité)

- **Fusion des PR** : jusqu'à 33 PR `ci/php-8-6`, la PR d'US-322, trois PR et la PR de release du plugin de santé, et les PR de la démo.
- **GO de tag** : v0.8.0 du plugin de santé ; un plugin d'US-333 seulement si `src/` change.
- **Secrets Dependency-Track** dans le dépôt de la démo, quand il le souhaite, pour planifier US-327.

## Contrainte d'exécution

- **Plugins** : US-333 et US-322 en parallèle de la démo dès le début. Au plus 2 workers lancent des tests en même temps. Dans `sylius-bulk-actions-plugin`, la PR d'US-322 passe avant celle d'US-333.
- **Plugin de santé, une PR à la fois** (`config/services.php` et `translations/` partagés) : US-320, puis US-300, puis US-301, puis la PR de release v0.8.0.
- **Démo, une PR à la fois** (pas de PR empilées), dans cet ordre :
  1. cette planification ;
  2. T-TECH-65-03 ;
  3. T-TECH-65-04 ;
  4. T-TECH-65-05, après le GO du tag v0.8.0 ;
  5. T-TECH-65-06.
- Lock écrit avec Composer 2.10.3. On n'ignore aucun avis de l'audit Composer : `policy.advisories.block` reste actif.

## Ordre d'exécution

```mermaid
graph LR
    P[planification] --> T03[T-TECH-65-03 proof-check bloquant sur PR]
    T03 --> T04[T-TECH-65-04 montées de #280]
    T04 --> T05[T-TECH-65-05 santé v0.8.0 dans la démo]
    T05 --> T06[T-TECH-65-06 relevé et preuve]
    A1[T-333-01 relevé 8.6 et Rector] --> A2[T-333-02 16 dépôts]
    A1 --> A3[T-333-03 17 dépôts]
    A2 --> A4[T-333-04 corrections]
    A3 --> A4
    A4 --> A5[T-333-05 run planifié du 2026-12-19]
    B1[T-322-01 relevé et rouge] --> B2[T-322-02 helpers] --> B3[T-322-03 20 runs]
    B3 --> A3
    C1[US-320 --fail-on] --> C2[US-300 sondes de boutique] --> C3[US-301 sondes de catalogue] --> R[release v0.8.0 sur GO]
    R --> T05
```

## Portes

- **Avant de commencer** : `main` de la démo est vert (run 49087627429 du 2026-12-13, health check 22 ok / 1 warning).
- **Après chaque fusion** : la CI de `main` est suivie (règle 32).
- **Rouge valide** (règle 26) : un échec d'assertion vu en CI, dans le run du SHA poussé, sur les suites unitaire et non unitaire. La démo est comprise.
- **Tableaux de cas** : une ligne de test par ligne (règle 33).
- **Preuve** : une PR de la démo qui ajoute ou retire un fichier `*Test.php` embarque `proof.json` rafraîchi (règle 34).
- **Schéma** : lire le `--dump-sql` de production avant une story de schéma, et pas de `IF NOT EXISTS` sans test de la table préexistante (règles 35 et 36).
- **Après chaque déploiement de la démo** : le relevé `tmonier:health:check --format=json` est noté dans la PR de suivi (règle 37).
- **Pendant le run du rouge** : rien n'est poussé. Le vert et les commits de suivi sont regroupés en un seul push quand c'est possible (règle 38).
- **Tout test ajouté**, y compris une garde de configuration, a son commit rouge poussé avant le correctif (règle 39).
- **Avant de pousser un rouge** : PHPStan, ECS et la migration complète passent en local dans Docker. Le run du rouge ne montre que des échecs d'assertion, sans erreur SQL, PHPStan ou ECS (règle 40).
- **Échec de construction Railway** : si `composer install` signale une archive illisible (« is not a zip archive »), la construction est relancée une fois sans GO. La relance est tracée dans la PR de suivi, avec le délai entre l'échec et la reprise. Toute autre écriture en production demande le GO de Thibaut (règle 41).
- **Worker qui boucle** : un worker qui renvoie deux fois de suite le même rapport est arrêté. Sa sortie est gardée et l'orchestrateur reprend sa tâche (règle 42).
- **Plugin à matrice Symfony** : avant de pousser un rouge, PHPStan passe sur la version de Symfony la plus basse et sur la plus haute de la matrice (règle 43, A-62-3).
- **Rector avant chaque push** : `vendor/bin/rector process --dry-run` passe en local dans Docker, avec son code de sortie lu, en plus de PHPStan et ECS (règle 31). Cela vaut pour la démo et pour chaque plugin dont la CI lance Rector (règle 44, A-63-1).
- **proof-check avant chaque push de la démo** : `php bin/proof-check` passe sur l'hôte avant chaque push et après chaque rebase, avec son code de sortie lu (règle 45, A-64-1).
- **Interdits sans Thibaut** : aucun tag sans son GO, aucune écriture en production sans son GO. Les fusions et Packagist restent à Thibaut.
