# Revue du sprint 63 — Dépréciations de la démo, journal des tests en échec et serveur MCP de Sylius 0.3

**Date** : 2026-12-10. Sprint exécuté du 2026-12-07 au 2026-12-10. Le créneau prévu allait du 2027-03-04 au 2027-03-18.

**Objectif** : une dépréciation qui nomme une classe de la démo est comptée côté démo, le journal d'un morceau PHPUnit en échec est lisible dans son artefact, la démo et le plugin b2b-mcp tournent sur `sylius/mcp-server-plugin` 0.3, et la démo sur Sylius 2.3.4.

**Objectif atteint.**
- **Les quatre stories sont « done »** : US-328, US-275, US-329 et US-330.
- **A-62-2 est livrée** (T-TECH-63-03) : sur `main`, le résumé passe de 333 dépréciations des dépendances et 0 de la démo à 264 et 69.
- **Chiffres :** 6 points « done » sur 6 engagés (capacité 15, engagement à 40 %). Deux tâches de sécurité et de veille, demandées en cours de sprint, sont aussi faites (T-TECH-63-05 et T-TECH-63-06).
- **Release :** `tmonier/sylius-b2b-mcp-plugin` v2.0.0, taguée le 2026-12-08 sur GO de Thibaut.
- **Production :**
  - les déploiements de #271, #272, #273 et #274 ont tous réussi du premier coup ; A-61-2 n'a pas eu à servir ;
  - dernier relevé `tmonier:health:check`, le 2026-12-10 après #274 : 22 `ok` et 1 `warning`, `environment.opcache` (SAPI CLI de `railway ssh`, déjà présent aux sprints 61 et 62) ;
  - la prod tourne en Sylius 2.3.4, FrankenPHP 1.14.1, PHP 8.5.13, avec `/mcp/shop` protégé par OAuth.

## Stories

| Story | Points | PR | Rouge prouvé en CI | Statut |
|-------|--------|----|--------------------|--------|
| [US-328](../../backlog/user-stories/US-328.md) journal `var/log/test.log` d'un morceau en échec | 1 | démo [#270](https://github.com/thibmonier/sylius-b2b-demo/pull/270) | rouge provoqué sur une branche jetable (run 48052119133), artefact vérifié | **Done** |
| [US-275](../../backlog/user-stories/US-275.md) plugin b2b-mcp sur le serveur MCP de Sylius 0.3 | 2 | MCP [#20](https://github.com/thibmonier/sylius-b2b-mcp-plugin/pull/20), release [#21](https://github.com/thibmonier/sylius-b2b-mcp-plugin/pull/21) | `084a8ed` (run 47872942386) | **Done** (v2.0.0) |
| [US-329](../../backlog/user-stories/US-329.md) démo sur MCP 0.3, point d'entrée `/mcp/shop` | 2 | démo [#271](https://github.com/thibmonier/sylius-b2b-demo/pull/271) | `272ae6d` (run 48062010673) | **Done** |
| [US-330](../../backlog/user-stories/US-330.md) démo sur Sylius 2.3.4 | 1 | démo [#272](https://github.com/thibmonier/sylius-b2b-demo/pull/272) | aucun test ajouté : la garantie existante (`TelemetryAbsentInProdTest`) est restée verte | **Done** |

**Livré : 6/6 points.** Vélocité : 6. Vélocités précédentes : 4 au sprint 62, 11 au sprint 61, 14 au sprint 60.

## Démonstration

1. **Part de la démo dans les dépréciations** (T-TECH-63-03, A-62-2) : `bin/ci-deprecation-report` lit le message. Une dépréciation qui nomme une classe `App\` est comptée côté démo, même si PHPUnit l'attribue aux dépendances. Rouge run 48006414311, vert 48043889350. Sur `main`, la part de la démo est passée de 0 à 69.
2. **Journal d'un morceau en échec** (US-328) : une étape `if: failure()` copie `var/log/test.log` dans l'artefact du morceau PHPUnit.
3. **Serveur MCP de Sylius 0.3** (US-275, US-329) :
   - le plugin b2b-mcp passe sur `mcp/sdk` 0.9 et `mcp-bundle` 0.15, avec un registre par serveur ;
   - la démo expose `/mcp/shop` ; l'ancien `/_mcp` ne figure plus dans la configuration (test dédié) ;
   - en prod, `/mcp/shop` répond 401 OAuth sur les deux domaines, et `/mcp` répond 404.
4. **Sylius 2.3.4** (US-330) : la télémétrie passe dans `sylius/telemetry` 1.1. Ses services gardent le préfixe `sylius.telemetry.*`, et `RemoveTelemetryServicesPass` les retire toujours : 0 service en prod.
5. **Sécurité de l'image** (T-TECH-63-05, #273) :
   - FrankenPHP 1.14.1 corrige trois avis du 2026-12-03 ; aucun n'était atteignable dans la démo (JIT désactivé, `root` fixe, pas de `match` de worker) ;
   - la même PR corrige CVE-2026-139281 (`linux-libc-dev` 6.1.194-1). Le scan Trivy de `main` la signalait depuis #272, parce que la couche apt venait du cache.
6. **Veille de la semaine 50** (T-TECH-63-06, #274, issue [#269](https://github.com/thibmonier/sylius-b2b-demo/issues/269)) :
   - PHPStan 2.4.0, PHPUnit 13.5.2 et phpcov 13.3.1 dans la démo ;
   - Rector 2.9.2 plantait sur chaque fichier sous PHPStan 2.4.0 ; la 2.9.4 corrige le plantage ;
   - 16 plugins ont `main` rouge depuis PHPStan 2.4.0 : c'est US-331, prévue au sprint 64.

## Tâches techniques

| Tâche | PR | Statut |
|-------|----|--------|
| T-TECH-63-01 planification, sprint 62 clos | [#266](https://github.com/thibmonier/sylius-b2b-demo/pull/266), [#267](https://github.com/thibmonier/sylius-b2b-demo/pull/267) | Fait |
| T-TECH-63-02 (A-62-3) règle 43 | [#267](https://github.com/thibmonier/sylius-b2b-demo/pull/267) | Fait |
| T-TECH-63-03 (A-62-2) attribution des dépréciations | [#268](https://github.com/thibmonier/sylius-b2b-demo/pull/268) | Fait |
| T-TECH-63-04 `compat-refresh`, `proof-refresh`, CI de `main`, relevé après déploiement | [#274](https://github.com/thibmonier/sylius-b2b-demo/pull/274) | Fait. CI de `main` verte après #273 (run 48487609690) et après #274 (run 48501351856) |
| T-TECH-63-05 image FrankenPHP 1.14.1 et CVE-2026-139281 | [#273](https://github.com/thibmonier/sylius-b2b-demo/pull/273) | Fait |
| T-TECH-63-06 veille de la semaine 50 | [#274](https://github.com/thibmonier/sylius-b2b-demo/pull/274) | Fait |

Hors plan : [#265](https://github.com/thibmonier/sylius-b2b-demo/pull/265), fast-uri 3.1.9 et serialize-javascript 7.1.3 (5 alertes Dependabot), le 2026-12-07.

## Écarts à signaler

1. **CI de `main` rouge après #272** (run 48375241291), à cause du seul scan de l'image : CVE-2026-139281, critique, corrigée en amont. Le `Dockerfile` met bien ces paquets à jour, mais la couche apt venait du cache, parce que `APT_SECURITY_REFRESH` n'avait pas changé. Railway a déployé quand même : il déploie `main` même quand la CI est rouge. Corrigé par #273.
2. **Rector non lancé en local avant le push de #274.** Le premier run (48489290517) est tombé sur le plantage de Rector 2.9.2 sous PHPStan 2.4.0, que le run local n'avait pas montré. La règle 31 ne cite que PHPStan et ECS.
3. **16 plugins rouges depuis le 2026-12-05.** Le rapport de veille du 2026-12-07 les a listés, mais le tri n'a été fait que le 2026-12-10, à la demande de Thibaut.
4. **Tests unitaires locaux de la démo dans l'image Alpine :** 46 erreurs et 11 échecs dus à l'image (pas de git, pas de `pcntl`). La CI, qui fait foi, est verte sur les quatre morceaux.
5. **Commit de fusion de `main` sans les lignes d'attribution**, sur la branche de #273 : modifié avant le push, rien de publié.

Règles vérifiées dans l'historique des PR :
- **Règle 26 et 39 :** respectées. Chaque test ajouté a son rouge en CI avant le correctif (#268, MCP #20, #271).
- **Règle 32 :** CI de `main` suivie après chaque fusion.
- **Règle 37 :** relevé en lecture seule après chaque déploiement de la démo.
- **Règle 38 :** aucun push pendant un run rouge en cours.
- **Règle 41 :** aucun échec de construction, donc rien à relancer.
- **Règle 43 :** appliquée dans le plugin MCP : PHPStan sur Symfony ^7.4 et ^8.0 avant le rouge `084a8ed`.

## Retours du Product Owner (Thibaut)

- 2026-12-07 : US-275 redécoupée après la mesure (plugin 2 points, démo dans US-329), gardée au sprint.
- 2026-12-08 : GO de la release v2.0.0 du plugin b2b-mcp ; US-330 (Sylius 2.3.4) ajoutée au sprint.
- 2026-12-09 : évaluation et montée de FrankenPHP demandées après les avis de sécurité.
- 2026-12-10 : traitement de l'issue de veille #269 ; story dédiée pour les 16 plugins rouges au sprint 64.

## Impact sur le backlog

| Action | Story | Description |
|--------|-------|-------------|
| Ajoutée | [US-331](../../backlog/user-stories/US-331.md) | Plugins : `main` de nouveau vert après PHPStan 2.4 (16 dépôts), 5 points, sprint 64 |
| Ajoutée | [US-332](../../backlog/user-stories/US-332.md) | Démo : les 69 dépréciations de la démo corrigées, 3 points, sprint 64 (décision de Thibaut du 2026-12-10) |

## Reste à faire

1. Fermer l'issue de veille [#269](https://github.com/thibmonier/sylius-b2b-demo/issues/269) : chaque point est traité ou rattaché à une story.
2. ~~69 dépréciations de la démo à arbitrer.~~ US-332, sprint 64 (décision de Thibaut du 2026-12-10).
3. Planifier le sprint 64, avec US-331, US-332 et les actions A-63-1 à A-63-3. Autres candidates : US-327 (dès que les secrets Dependency-Track sont créés), US-315, US-313, US-300 à US-302.
