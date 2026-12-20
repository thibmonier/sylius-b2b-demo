# Revue du sprint 66 — Sondes de commandes et plugins B2B (lot 2), Rector dans les 33 plugins, SBOM vers Dependency-Track

**Date** : 2026-12-20. Sprint exécuté du 2026-12-14 au 2026-12-20. Le créneau prévu allait du 2027-04-15 au 2027-04-29.

**Objectif** : le plugin de santé voit les commandes immobilisées, les paiements en échec et la dérive des paniers abandonnés, cinq plugins B2B de plus remontent leurs sondes, Rector tourne dans la CI des 33 plugins, et le SBOM de la démo part dans Dependency-Track à chaque push sur `main`.

**Objectif atteint, sauf le premier envoi vers Dependency-Track, laissé de côté par décision de Thibaut.**
- **Sondes de commandes :** plugin de santé v0.9.0, tagué sur GO le 2026-12-17. Quatre sondes `shop.*` : commandes payées non expédiées, commandes impayées, paiements en échec sur 24 h, dérive du taux de paniers abandonnés.
- **Plugins B2B, lot 2 :** une sonde dans chacun des cinq dépôts (punchout-cxml, facturx, einvoice-transmission, company-verification, b2b-mcp), cinq releases mineures. En production : 41 sondes.
- **Rector :** les changements de `src/` et l'étape « Check Rector » sont dans les 10 dépôts restants. Rector tourne donc dans la CI des 33 plugins. Huit releases de correctif.
- **SBOM :** le script `bin/dependency-track-upload` et l'étape de CI sont livrés. Sans secrets, l'envoi est ignoré. Le 2026-12-20, Thibaut décide que l'envoi ne doit pas être obligatoire : le premier envoi est laissé de côté et US-327 est close.
- **Chiffres :** 16 points « done » sur 16 engagés (capacité 15, engagement à 107 %). 21 tâches planifiées faites, 1 sautée (T-327-03) ; T-TECH-66-04, ajoutée le 2026-12-19, est bloquée.
- **Production :**
  - tous les déploiements du sprint ont réussi ;
  - dernier relevé `tmonier:health:check`, le 2026-12-20 après #311 : 37 `ok` et 4 `warning`, tous acceptés : `environment.opcache` (SAPI CLI de `railway ssh`), `shop.products_out_of_stock` (13 ruptures voulues, US-198), `shop.orders_unshipped` et `shop.orders_unpaid` (commandes 5, 10 et 7 des fixtures, choix de Thibaut du 2026-12-17).

## Stories

| Story | Points | PR | Rouge prouvé en CI | Statut |
|-------|--------|----|--------------------|--------|
| [US-302](../../backlog/user-stories/US-302.md) Sondes de flux de commandes | 5 | platform-health #36, release #37 | 49499884549 (41 + 12 échecs, 0 erreur) | **Done** (v0.9.0) |
| [US-305](../../backlog/user-stories/US-305.md) Sondes des plugins B2B, lot 2 | 5 | punchout-cxml #13, facturx #20, einvoice-transmission #9, company-verification #8, b2b-mcp #23 ; démo #303, #307 | 49616864037, 49650621435, 49650529990, 49747083571 puis 49749834129, 49744812047 | **Done** (5 releases) |
| [US-334](../../backlog/user-stories/US-334.md) Rector dans `src/` et étape « Check Rector » | 3 | 10 PR (company-verification #7, sales-copilot #18, quick-order #17, quote-request #17, registration-approval #14, channel-access #12, purchase-approval #24, trade-credit #21, webhook-outbox #16, command-palette #15) | Aucun test ajouté (types et syntaxe) | **Done** (8 releases) |
| [US-327](../../backlog/user-stories/US-327.md) SBOM envoyé à Dependency-Track | 3 | démo #300, #312 | 49489054048 (5 échecs d'assertion) | **Done** (premier envoi laissé de côté) |

**Livré : 16/16 points.** Vélocité : 16. Vélocités précédentes : 19 au sprint 65, 16 au sprint 64, 6 au sprint 63.

## Démonstration

1. **Sondes de commandes** (US-302) : sur la page de santé de la démo, les commandes payées non expédiées depuis plus de 3 jours et la commande impayée depuis plus de 30 jours ressortent en avertissement, avec un lien vers la grille filtrée. Seuils réglables (`orders.unshipped_after_days`, `orders.unpaid_after_days`). Le relevé A-65-2 sur les fixtures a été fait avant le tag : les avertissements étaient connus et décidés avant la production.
2. **Sondes des plugins B2B** (US-305) :
   - `punchout.refused_requests` : requêtes refusées (≥ 400) sur 24 h ;
   - `facturx.seller_settings` : canal actif sans raison sociale ni identifiant fiscal ; critical quand l'interrupteur global est coupé ;
   - `einvoice.transmitter` : transmetteur nul alors que des factures sont journalisées ;
   - `company_verification.unverified_backlog` : entreprises non vérifiées depuis plus de 24 h, jamais vérifiées comprises ;
   - `mcp.tool_errors` : appels d'outils MCP en erreur sur 24 h.
   Chaque plugin reste installable sans le plugin de santé (test de boot sans santé).
3. **Rector** (US-334) : l'étape « Check Rector » tourne dans les 33 workflows ; les 10 derniers dépôts ont reçu les changements de `src/`. Une règle a été écartée sur `PaymentCsvReader.php` (trade-credit).
4. **SBOM** (US-327) : sur chaque push vers `main`, l'étape « SBOM upload (Dependency-Track) » envoie le SBOM CycloneDX si les secrets existent, et écrit « envoi ignoré » sinon. `bin/sbom-fetch` récupère le SBOM du dernier run vert de `main` dans `var/sbom`.

## Tâches techniques

| Tâche | PR | Statut |
|-------|----|--------|
| T-TECH-66-01 sprint 65 clos, sprint 66 planifié | [#297](https://github.com/thibmonier/sylius-b2b-demo/pull/297) | Fait |
| T-TECH-66-02 (A-65-1) consigne fixe et versionnée des workers | [#299](https://github.com/thibmonier/sylius-b2b-demo/pull/299) | Fait. `project-management/worker-brief.md` version 2 |
| T-TECH-66-03 `compat-refresh`, `proof-refresh`, CI de `main`, relevé après déploiement | [#312](https://github.com/thibmonier/sylius-b2b-demo/pull/312) | Fait. CI de `main` verte après #311 (run 50640206990) et après #312 (run 50642321496) |
| T-TECH-66-04 retirer l'exclusion d'API Platform 5.1 | — | **Bloquée** par [Sylius/Sylius#19442](https://github.com/Sylius/Sylius/issues/19442), reportée |

Hors plan :
- sécurité de la démo :
  - [#301](https://github.com/thibmonier/sylius-b2b-demo/pull/301) setasign/fpdi 2.6.11 ;
  - [#302](https://github.com/thibmonier/sylius-b2b-demo/pull/302) Symfony 8.2.2 et UX 3.9.1, avec un contournement temporaire de Sylius 2.3.4 ;
  - [#308](https://github.com/thibmonier/sylius-b2b-demo/pull/308) grid-bundle 1.16.3, mcp-server-plugin 0.4.0, b2b-mcp v2.1.1 ;
  - [#309](https://github.com/thibmonier/sylius-b2b-demo/pull/309) semver 6.3.2 (alerte Dependabot) et `bin/sbom-fetch` ;
  - [#310](https://github.com/thibmonier/sylius-b2b-demo/pull/310) FrankenPHP 1.14.2 / PHP 8.6.1 et supercronic v0.2.52 ;
- [#307](https://github.com/thibmonier/sylius-b2b-demo/pull/307) Sylius 2.3.5 : le contournement de #302 retiré, punchout-cxml v1.4.0 ;
- [#311](https://github.com/thibmonier/sylius-b2b-demo/pull/311) API Platform gardée sous 5.1 ;
- backlog : [#304](https://github.com/thibmonier/sylius-b2b-demo/pull/304) EPIC-24 (sécurité des transactions, US-336 à US-347, 53 points), [#305](https://github.com/thibmonier/sylius-b2b-demo/pull/305) US-348 et US-349 ;
- [#306](https://github.com/thibmonier/sylius-b2b-demo/pull/306) preuve et compatibilité après les releases du 2026-12-17.

## Écarts à signaler

1. **`main` de la démo rouge trois fois sur l'audit de dépendances,** chaque fois après la publication d'avis le jour même : fpdi (2026-12-16), 85 avis Symfony (2026-12-16), grid-bundle et mcp-server-plugin (2026-12-17). Chaque fois, une PR de correction le jour même (#301, #302, #308). Les versions visées tournaient déjà en production : elles y sont restées jusqu'au déploiement de chaque correctif.
2. **Deux incompatibilités de Sylius avec ses dépendances :**
   - ux-autocomplete 3.9.1 contre Sylius 2.3.4 (issue Sylius #19430) : page d'édition produit en 500. Contournement dans la démo (#302), retiré avec Sylius 2.3.5 (#307). La release punchout-cxml v1.4.0 a attendu un jour ;
   - API Platform 5.1.0 contre Sylius 2.3.5 (issue Sylius #19442, ouverte le 2026-12-19) : `lint:container` échoue. Exclusion dans la démo (#311) ; les jobs Sylius 2.3 des plugins seront rouges à leur prochain run avec des dépendances fraîches, rouge attendu sur décision de Thibaut.
3. **Deux premiers rouges invalides** (erreur et non échec d'assertion, règles 26 et 40) : health #36 sur PostgreSQL et company-verification #8 sur PHPStan en PHP 8.2. Chacun suivi d'un rouge valide avant le correctif.
4. **Premier run de #303 rouge pour trois causes à la fois :** inventaire des sondes du test de santé (32 → 40), avis Guzzle publié le jour même, nouvelles CVE critiques de linux-libc-dev. Tout corrigé dans #303, sur décision de Thibaut.
5. **Run planifié des plugins du 2026-12-19 :** 35 sur 36 verts. erp-flatfile rouge d'abord sur un 502 de Docker Hub, puis, à la relance, sur API Platform 5.1 (écart 2).
6. **US-327 close sans premier envoi** : la case de la DoD est barrée avec le motif (décision de Thibaut du 2026-12-20).
7. **`git fetch` et `git push` en SSH refusés le 2026-12-18 :** la clé n'était pas chargée dans l'agent. Push fait en HTTPS ; bloc `Host github.com` (`AddKeysToAgent`, `UseKeychain`) proposé pour `~/.ssh/config`, à ajouter par Thibaut (le hook du projet bloque l'écriture de ce fichier).

## Retours du Product Owner (Thibaut)

- 2026-12-14 : périmètre à 16 points (107 %), tous engagés ; seuils d'US-302 ; une sonde par dépôt pour US-305 ; US-327 « code d'abord ».
- 2026-12-16 : `facturx.seller_settings` en critical quand l'interrupteur global est coupé ; `company_verification.unverified_backlog` compte aussi les entreprises jamais vérifiées ; fpdi dans la PR de suivi ; option A pour ux-autocomplete (contournement dans la démo) ; attendre Sylius pour les 9 plugins touchés par #19430.
- 2026-12-17 : GO des 13 releases et de punchout v1.4.0 ; avertissements de commandes des fixtures acceptés ; API Sylius coupée en production ; 4 CVE critiques sans correctif relevées, attente de la version suivante de FrankenPHP ; EPIC-24, US-348 et US-349 au backlog.
- 2026-12-18 : GO de la montée de FrankenPHP 1.14.2, puis de supercronic v0.2.52.
- 2026-12-19 : API Platform 5.1 : attendre Sylius, exclusion dans la démo seule, issue ouverte chez Sylius.
- 2026-12-20 : Dependency-Track non obligatoire, laissé de côté.

## Impact sur le backlog

| Action | Story | Description |
|--------|-------|-------------|
| Ajoutée | EPIC-24, US-336 à US-347 | Sécurité des transactions (order-risk, account-security), 53 points |
| Ajoutée | [US-348](../../backlog/user-stories/US-348.md) | Page des plugins : versions de Packagist, retard visible, 3 points |
| Ajoutée | [US-349](../../backlog/user-stories/US-349.md) | Marketplace Sylius : plugins éligibles publiés, 5 points, après GO |
| Reportée | T-TECH-66-04 | Retirer l'exclusion d'API Platform 5.1 quand Sylius corrige #19442 |
| Décidée | US-327 | Envoi à Dependency-Track facultatif |

## Reste à faire

1. Suivre Sylius/Sylius#19442. À la release du correctif : Sylius monté dans la démo, exclusion retirée (T-TECH-66-04), CI de `main` des plugins relancée.
2. supercronic : 6 CVE HIGH restent jusqu'à une version compilée avec Go 1.27.5.
3. Planifier le sprint 67. Candidates : EPIC-24, US-348, US-349.
