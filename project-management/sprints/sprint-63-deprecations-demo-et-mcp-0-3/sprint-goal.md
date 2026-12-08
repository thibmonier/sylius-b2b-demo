# Sprint 63 — Dépréciations de la démo, journal des tests en échec et serveur MCP de Sylius 0.3

**Durée** : 2027-03-04 → 2027-03-18. C'est le créneau prévisionnel, comme pour les sprints 54 à 62. L'exécution réelle commence le 2026-12-07.
**Capacité** : 15 points + tâches techniques
**Engagement** : **6 points (4 stories), soit 40 % de la capacité** + 4 tâches techniques, dont deux faites à la planification. Périmètre choisi par Thibaut le 2026-12-07 (« Dette CI + MCP 0.3 »). US-327 attend les secrets Dependency-Track ; EPIC-22 reste au backlog. Le 2026-12-08, Thibaut ajoute US-330 (Sylius 2.3.4, 1 point).

## Sprint Goal

Une dépréciation qui nomme une classe de la démo est comptée côté démo, le journal d'un morceau PHPUnit en échec est lisible dans son artefact, la démo et le plugin b2b-mcp tournent sur `sylius/mcp-server-plugin` 0.3, et la démo sur Sylius 2.3.4.

## Stories

| ID | Titre | Dépôt | Points | MoSCoW |
|----|-------|-------|--------|--------|
| [US-328](../../backlog/user-stories/US-328.md) | CI : le journal `var/log/test.log` d'un morceau PHPUnit en échec est publié | `sylius-b2b-demo` | 1 | Should |
| [US-275](../../backlog/user-stories/US-275.md) | Serveur MCP de Sylius 0.3 : plugin b2b-mcp | `sylius-b2b-mcp-plugin` | 2 | Should |
| [US-329](../../backlog/user-stories/US-329.md) | Démo sur le serveur MCP de Sylius 0.3 (point d'entrée `/mcp/shop`) | `sylius-b2b-demo` | 2 | Should |
| [US-330](../../backlog/user-stories/US-330.md) | Démo sur Sylius 2.3.4 (télémétrie extraite dans `sylius/telemetry` ^1.1) | `sylius-b2b-demo` | 1 | Should |

## Décisions de cadrage (2026-12-07)

1. **Périmètre** : A-62-2, US-328 et US-275 (4 points). C'est le choix de Thibaut du 2026-12-07.
2. **Actions A-62-1 à A-62-3**, approuvées le 2026-11-30 (ROTI du sprint 62 : 5) :
   - A-62-1 est faite : le sprint 62 est clos par #266 ;
   - A-62-2 devient la tâche T-TECH-63-03 ;
   - A-62-3 devient la règle 43 ci-dessous.
3. **US-275 est mesurée d'abord** (T-275-01, bornée à 3 h). Si le passage de `mcp/sdk` 0.3 à 0.9 dépasse 3 points, la tâche s'arrête et le redécoupage se fait avec Thibaut. La mesure a donné environ 4 points ; voir les décisions en cours de sprint.
4. **US-327** reste au backlog : les secrets `DEPENDENCY_TRACK_URL` et `DEPENDENCY_TRACK_API_KEY` ne sont pas encore créés dans le dépôt de la démo.

## Décisions en cours de sprint

| Date | Décision | Par |
|------|----------|-----|
| 2026-12-07 | Mesure T-275-01 : ≈ 4 points au lieu de 3 (75 erreurs PHPStan d'API de mcp/sdk 0.9, registre par serveur, point d'entrée `/mcp/shop`). US-275 se limite au plugin (2 points) ; la démo passe dans US-329 (2 points), gardée au sprint 63. Engagement porté à 5 points | Thibaut |
| 2026-12-08 | Sylius 2.3.4 publiée (avec 2.2.14, 2.1.18, 2.0.19, 1.14.23…), sans avis de sécurité ; la télémétrie passe dans `sylius/telemetry` ^1.1. US-330 (1 point) est ajoutée au sprint, après US-329. Engagement porté à 6 points | Thibaut |

## Découpage

| Tâche | Story | Type | Contenu | Heures |
|-------|-------|------|---------|--------|
| T-328-01 à 02 | US-328 | OPS | [US-328-tasks.md](tasks/US-328-tasks.md) | 2 h |
| T-275-01 à 03 | US-275 | DOC, BE, TEST, OPS | [US-275-tasks.md](tasks/US-275-tasks.md) | 11,5 h |
| T-329-01 à 03 | US-329 | TEST, BE, OPS | [US-329-tasks.md](tasks/US-329-tasks.md) | 5 h |
| T-330-01 à 02 | US-330 | OPS | [US-330-tasks.md](tasks/US-330-tasks.md) | 2,5 h |
| T-TECH-63-01 | — | OPS | Sprint 62 clos (#266), `current_sprint` passe à 63, sprint 63 planifié | 1 h |
| T-TECH-63-02 | — | DOC | **A-62-3** : règle 43 de la consigne des workers | 0,5 h |
| T-TECH-63-03 | — | TEST | **A-62-2** : `bin/ci-deprecation-report` compte côté démo toute dépréciation dont le message nomme une classe `App\`. PHPUnit attribue aux dépendances les dépréciations levées à la compilation du conteneur. Une ligne de test par cas, le rouge vu en CI avant le correctif, puis le résumé de `main` relevé avant et après | 2 h |
| T-TECH-63-04 | — | OPS | **Dernière tâche** : `compat-refresh` puis `proof-refresh` relus, CI de `main` suivie, relevé `tmonier:health:check` après le déploiement de la montée MCP | 1 h |

**Total** : 25,5 h, dont 4,5 h faites : 1,5 h à la planification (T-TECH-63-01 et T-TECH-63-02) et 3 h de mesure (T-275-01).

## Actions de Thibaut (hors capacité)

- **GO de la release** du plugin b2b-mcp, puis tag et Packagist (T-275-03). La PR de la démo n'est ouverte qu'après la publication de cette version.
- **Secrets Dependency-Track** dans le dépôt de la démo, quand il le souhaite, pour planifier US-327.

## Contrainte d'exécution

- **Plugin MCP** : T-275-01 puis T-275-02 dans `sylius-b2b-mcp-plugin`, en parallèle de la démo dès le début.
- **Démo, une PR à la fois** (pas de PR empilées), dans cet ordre :
  1. cette planification ;
  2. T-TECH-63-03 ;
  3. US-328 ;
  4. US-329, après la version du plugin ;
  5. US-330 (Sylius 2.3.4) ;
  6. T-TECH-63-04.
- Le rouge provoqué d'US-328 se fait sur une branche jetable, jamais fusionnée et sans PR. Elle ne compte pas comme une PR empilée.
- Lock écrit avec Composer 2.10.3. On n'ignore aucun avis de l'audit Composer : `policy.advisories.block` reste actif.

## Ordre d'exécution

```mermaid
graph LR
    P[planification] --> T03[T-TECH-63-03 dépréciations App]
    T03 --> S328[US-328 journal de test]
    M1[T-275-01 mesure mcp/sdk 0.9] --> M2[T-275-02 plugin b2b-mcp ^0.3]
    M2 --> M3[T-275-03 release, GO de Thibaut]
    S328 --> D4[US-329 démo ^0.3]
    M3 --> D4
    D4 --> S330[US-330 Sylius 2.3.4]
    S330 --> T04[T-TECH-63-04 relevé et preuve]
```

## Portes

- **Avant de commencer** : `main` de la démo et du plugin MCP sont verts.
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
- **Plugin à matrice Symfony** : avant de pousser un rouge, PHPStan passe sur la version de Symfony la plus basse et sur la plus haute de la matrice. Pour le plugin b2b-mcp, c'est `^7.4` et `^8.0` (règle 43, A-62-3).
- **Interdits sans Thibaut** : aucun tag sans son GO, aucune écriture en production sans son GO. Les fusions et Packagist restent à Thibaut.
