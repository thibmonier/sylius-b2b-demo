# Revue du sprint 64 — Plugins au vert sous PHPStan 2.4, PR Dependabot des plugins, dépréciations de la démo et PHP 8.6

**Date** : 2026-12-11. Sprint exécuté du 2026-12-10 au 2026-12-11. Le créneau prévu allait du 2027-03-18 au 2027-04-01.

**Objectif** : le `main` des 16 plugins rouges repasse au vert sous PHPStan 2.4, les PR Dependabot ouvertes des plugins sont fusionnées ou fermées avec une raison, et la démo ne lève plus aucune dépréciation qui nomme une de ses classes.

**Objectif atteint, sous réserve d'une confirmation.**
- **Plugins :** les 33 plugins ont leur dernier build de `main` vert le 2026-12-11, dont les 16 qui étaient rouges depuis le 2026-12-05. La dernière tâche (T-331-04) attend le run planifié du 2026-12-12 : c'est lui qui a révélé la panne, c'est lui qui doit confirmer la réparation.
- **Dependabot :** aucune PR Dependabot ouverte dans les plugins. Les deux PR du thème (#36, #37) sont hors périmètre depuis T-315-01.
- **Dépréciations :** la démo est à 0 sur `main`. Les 69 restantes viennent des bundles Sylius et sont comptées à part, dans la colonne « Demo, upstream fix ».
- **Chiffres :** 11 points « done » sur 16 engagés (capacité 15, engagement à 107 % après l'ajout d'US-313). US-331 (5 points) est à 3 tâches sur 4.
- **Mise à jour du 2026-12-13 :** le run planifié du 2026-12-12 est vert dans les 33 plugins, dont les 16 rouges du 2026-12-05. T-331-04 et US-331 sont faites : 16 points sur 16.
- **Production :**
  - la démo tourne en **PHP 8.6.0** (ZTS) sur FrankenPHP 1.14.1 et Symfony 8.2.1 ;
  - les déploiements de #277 à #285 ont tous réussi du premier coup ;
  - dernier relevé `tmonier:health:check`, le 2026-12-11 à 15:02 après #285 : 22 `ok` et 1 `warning`, `environment.opcache` (SAPI CLI de `railway ssh`, déjà présent aux sprints 61 à 63).
- **Releases de plugins**, toutes sur GO de Thibaut : order-hold v1.0.1, digital-product-passport v0.4.1, facturx v1.2.2, trade-credit v1.2.1, purchase-approval v1.5.1 (vues sur Packagist).

## Stories

| Story | Points | PR | Rouge prouvé en CI | Statut |
|-------|--------|----|--------------------|--------|
| [US-331](../../backlog/user-stories/US-331.md) `main` des 16 plugins vert sous PHPStan 2.4 | 5 | 16 PR `fix/phpstan-2-4`, toutes fusionnées | le rouge est celui de `main` depuis le run planifié du 2026-12-05 (étape « Run static analysis ») | **Fait** (4/4 : run planifié du 2026-12-12 vert, mis à jour le 2026-12-13) |
| [US-315](../../backlog/user-stories/US-315.md) PR Dependabot des plugins | 3 | dpp #22, facturx #17, order-hold #10, platform-health #29, company-accounts #13, quick-order #14, webhook-outbox #13, purchase-approval #19, trade-credit #16 | aucun test ajouté | **Done** |
| [US-332](../../backlog/user-stories/US-332.md) les 69 dépréciations de la démo | 3 | démo [#277](https://github.com/thibmonier/sylius-b2b-demo/pull/277) | run 48520111932 (13 échecs d'assertion) | **Done** |
| [US-313](../../backlog/user-stories/US-313.md) démo en PHP 8.6 sur FrankenPHP 1.14 (ajoutée le 2026-12-11) | 5 | démo [#283](https://github.com/thibmonier/sylius-b2b-demo/pull/283), [#284](https://github.com/thibmonier/sylius-b2b-demo/pull/284) | runs 48756281067 (4 lignes de `PhpVersionTest`) et 48761357043 (veille PHP) | **Done** |

**Livré : 11/16 points.** Vélocité : 11. Vélocités précédentes : 6 au sprint 63, 4 au sprint 62, 11 au sprint 61.

## Démonstration

1. **Plugins au vert** (US-331) :
   - 13 dépôts tombaient sur `argument.type` : des callbacks `array_map` sur `getExtensionConfig()`, dont le type a changé avec Symfony 8.2. Corrigé sans baseline ni `ignoreErrors`, PHPStan lancé sur le Symfony le plus bas et le plus haut ;
   - quote-request et registration-approval envoyaient « trop de courriels » : sous Symfony 8.2, `MailerAssertionsTrait` voit aussi les courriels des requêtes précédentes. Les tests ont été corrigés, les assertions sont inchangées ;
   - Symfony 6.4 sort des matrices de CI (api-platform/state 4.4.9 exige Symfony 7.4, choix de Thibaut du 2026-12-10). `compat-refresh` le montre pour 13 plugins.
2. **PR Dependabot** (US-315) : les contraintes phpunit sont élargies dans la PR d'US-331 du même dépôt. Les PR Dependabot remplacées sont fermées avec un renvoi.
3. **Dépréciations** (US-332) : la seule famille restante (69, `classes.interface` des bundles Sylius) a sa colonne « Demo, upstream fix ». La part de la démo est à 0 sur `main`.
4. **PHP 8.6** (US-313) :
   - image `dunglas/frankenphp:1-php8.6-bookworm` épinglée par digest, `mbstring` ajouté, `apcu` retiré ; CI en 8.6, plateforme Composer en 8.6.0, contrainte racine gardée à `^8.5` (pas d'image `sylius-php` 8.6 pour les tests locaux) ;
   - aucune correction de code : la suite complète passe en 8.6 dès la bascule seule. PunchOut, Factur-X (117 tests, XSD EN 16931) et pages localisées vérifiés ;
   - mesures de l'ADR-0013 rejouées en 8.5 et 8.6, mode classique et worker, trois passes : la 8.6 est égale ou plus rapide de 0 à 2 ms au p50 ;
   - [ADR-0022](../../../docs/adr/0022-demo-en-php-8-6.md) remplace l'ADR-0021 ; la veille PHP vise maintenant PHP 8.7.
5. **Veille des versions** :
   - T-TECH-64-03 (A-63-2) : l'issue de veille signale une CVE corrigée par Debian mais absente de l'image de `main`. Le job `image-scan` lit le cache de `main`. Rouge 48547538250 ;
   - T-TECH-64-04 (A-63-3) : un plugin à `main` rouge est listé avec l'étape en échec et la date du premier run rouge (« ou avant » si les 50 runs lus sont rouges). Rouge 48749570860.
6. **Sécurité** : Symfony 8.2.1 et `css-what` 8.1.0 (GHSA-4x64-245j-54h4) dans [#281](https://github.com/thibmonier/sylius-b2b-demo/pull/281). `css-what` 8 est en ESM seul ; Node 24 le charge par `require(esm)`.

## Tâches techniques

| Tâche | PR | Statut |
|-------|----|--------|
| T-TECH-64-01 planification, sprint 63 clos | [#275](https://github.com/thibmonier/sylius-b2b-demo/pull/275), [#276](https://github.com/thibmonier/sylius-b2b-demo/pull/276) | Fait |
| T-TECH-64-02 (A-63-1) règle 44, Rector avant chaque push | [#276](https://github.com/thibmonier/sylius-b2b-demo/pull/276) | Fait |
| T-TECH-64-03 (A-63-2) correctifs Debian absents de l'image | [#278](https://github.com/thibmonier/sylius-b2b-demo/pull/278), [#279](https://github.com/thibmonier/sylius-b2b-demo/pull/279) | Fait |
| T-TECH-64-04 (A-63-3) étape en échec et date du premier rouge | [#282](https://github.com/thibmonier/sylius-b2b-demo/pull/282) | Fait |
| T-TECH-64-05 `compat-refresh`, `proof-refresh`, CI de `main`, relevé après déploiement | [#285](https://github.com/thibmonier/sylius-b2b-demo/pull/285) | Fait. CI de `main` verte après #284 (run 48789487376) et après #285 (run 48796757037) |

Hors plan : [#281](https://github.com/thibmonier/sylius-b2b-demo/pull/281), Symfony 8.2.1 et `css-what` 8.1.0 ; `smalot/pdfparser` v2.15.0 (PKSA-ktsg-5w3y-mfc6) dans #278.

## Écarts à signaler

1. **CI de `main` rouge après #278** (run 48673452566) : `proof.json` n'avait pas été rafraîchi alors que #278 ajoutait deux fichiers de test. Sur une PR, l'étape `proof-check` n'est qu'informative ; elle ne bloque que `main`. Railway a déployé quand même. Corrigé par #279 le lendemain matin. C'est le seul rouge de `main` du sprint ; les 11 autres runs de `main` sont verts.
2. **Audit Composer rouge sur la branche de T-TECH-64-03** (run 48668819553) : avis PKSA-ktsg-5w3y-mfc6 sur `smalot/pdfparser` (récursion sans fin dans `Form::getText()`), publié entre deux runs. Montée en v2.15.0 dans #278, sans `ignore`.
3. **Première série de mesures PHP 8.6 invalide** : `bench.sh` tombait sur le limiteur `DEMO_RATE_LIMIT_SHOP` (réponses 429). Série écartée, limites relevées dans le seul conteneur de mesure, piège ajouté à la méthode de l'ADR-0013.
4. **Engagement à 107 %** : US-313 ajoutée en cours de sprint sur décision de Thibaut, après l'issue de veille #280. Elle est livrée ; US-331 reste ouverte pour une raison de calendrier, pas de charge.
5. **Tests locaux de la démo toujours en PHP 8.5** : il n'existe pas d'image `sylius-php:8.6-alpine`. La CI, qui fait foi, est en 8.6.

Règles vérifiées dans l'historique des PR :
- **Règles 26 et 39 :** respectées. Chaque test ajouté a son rouge en CI avant le correctif (#277, #278, #282, #283, #284).
- **Règle 32 :** CI de `main` suivie après chaque fusion, démo et plugins.
- **Règle 37 :** relevé en lecture seule après chaque déploiement de la démo.
- **Règle 38 :** aucun push pendant un run rouge en cours.
- **Règle 40 :** `proof.json` oublié une fois (#278, écart 1).
- **Règles 43 et 44 :** PHPStan sur Symfony bas et haut, et Rector en local, avant chaque push des PR d'US-331 et de la démo.

## Retours du Product Owner (Thibaut)

- 2026-12-10 : Symfony 6.4 retiré des matrices des plugins (api-platform/state 4.4.9 exige 7.4) ; colonne « Demo, upstream fix » pour la famille amont des dépréciations.
- 2026-12-11 : US-313 ajoutée au sprint (« Sprint 64, en plus ») ; GO des cinq releases de plugins ; accord pour US-333.

## Impact sur le backlog

| Action | Story | Description |
|--------|-------|-------------|
| Ajoutée | [US-333](../../backlog/user-stories/US-333.md) | Plugins : PHP 8.6 dans la matrice de CI (33 dépôts), 5 points, Should, sprint 65 proposé |
| Ajoutée au sprint | [US-313](../../backlog/user-stories/US-313.md) | Démo en PHP 8.6, livrée |

## Reste à faire

1. **T-331-04** : lire le run planifié des plugins du 2026-12-12. Vert dans les 16 dépôts → US-331 « done ». Sinon, la veille donne l'étape en échec et la date du premier rouge (T-TECH-64-04). **Fait le 2026-12-13 : vert dans les 33 dépôts.**
2. Issue de veille [#280](https://github.com/thibmonier/sylius-b2b-demo/issues/280) : PHP 8.6 et Symfony 8.2.1 traités ; restent `phpstan/phpstan-doctrine` 2.1.9 et les cinq releases de plugins du 2026-12-11 à monter dans la démo.
3. Planifier le sprint 65. Candidates : la montée des six paquets de #280, l'étape `proof-check` bloquante sur PR (A-64-1), US-333 (PHP 8.6 dans les plugins, avec Rector dans leur CI, A-64-3), US-327 (dès que les secrets Dependency-Track sont créés), US-300 à US-302.
