# Revue du sprint 62 — Dépréciations amont de Symfony 8.2 et fixtures stables du plugin MCP

**Date** : 2026-11-30. Sprint exécuté le 2026-11-29. Le créneau prévu allait du 2027-02-18 au 2027-03-04.

**Objectif** : chaque dépréciation de Symfony 8.2 qui vient d'une dépendance a sa source amont et sa version de correction, et un rouge de la CI planifiée de `sylius-b2b-mcp-plugin` signale de nouveau une vraie régression.

**Objectif atteint sur le fond, avec un dernier point de DoD encore à constater.**
- **US-325 est « done ».**
  - Les familles de dépréciations sont relevées, et chacune a sa source amont (ou l'absence de correctif).
  - Le résumé de la CI sépare les dépréciations des dépendances de celles de la démo.
  - Les 15 dépréciations qui venaient en réalité de la démo sont corrigées dans la même PR.
- **US-326 est « done »** (2026-12-07).
  - La cause est établie, le correctif est fusionné, le rouge a été vu en CI puis le vert, et 20 + 20 exécutions locales sont vertes.
  - Le run planifié de `main` du plugin du 2026-12-05 (cron `0 1 * * 6`, parti à 08:32 UTC) est vert sur e3b6fb5 : [47499657851](https://github.com/thibmonier/sylius-b2b-mcp-plugin/actions/runs/47499657851), 9 jobs dont postgres:17.
- **Chiffres :** 4 points « done » sur 4 engagés (capacité 15, engagement à 27 %). Les 11 tâches sont faites.
- **Release :** aucune, le correctif d'US-326 ne touche que l'application de test.
- **Production :**
  - 5d6a693 (#256) a été déployé du premier coup le 2026-11-29 à 19:26 UTC ; A-61-2 n'a pas eu à servir.
  - Relevé `tmonier:health:check` à 20:35 : 22 `ok` et 1 `warning`, `environment.opcache`. Ce warning concerne la SAPI CLI de `railway ssh`, et il était déjà présent au sprint 61.

## Stories

| Story | Points | PR | Rouge prouvé en CI | Statut |
|-------|--------|----|--------------------|--------|
| [US-325](../../backlog/user-stories/US-325.md) dépréciations amont de Symfony 8.2 | 2 | démo [#256](https://github.com/thibmonier/sylius-b2b-demo/pull/256) | `326541f` (run 46273451303, 8 échecs d'assertion) ; `5427451` (run 46286042282, 15 échecs d'assertion) | **Done** |
| [US-326](../../backlog/user-stories/US-326.md) test instable du plugin MCP (e-mail en double aux fixtures) | 2 | MCP [#19](https://github.com/thibmonier/sylius-b2b-mcp-plugin/pull/19) ; fiche dans démo [#257](https://github.com/thibmonier/sylius-b2b-demo/pull/257) | `317e88d` (run 46268790602, échecs d'assertion sur les 7 jobs PHPUnit de la matrice) | **Done** (run planifié [47499657851](https://github.com/thibmonier/sylius-b2b-mcp-plugin/actions/runs/47499657851)) |

**Livré : 4/4 points.** Vélocité : 4. Sprint court de dette, choisi à la planification. Vélocités précédentes : 11 au sprint 61, 14 au sprint 60, 13 au sprint 59.

## Démonstration

1. **Relevé amont** (US-325, fiche, section « Relevé amont (2026-11-29) ») :
   - **`RouteLoaderInterface` → `#[AsRouteLoader]` :** la dépréciation vient de `sylius/resource-bundle` 1.14.2. Aucun ticket ni version corrective n'existe ; elle deviendra bloquante avec Symfony 9.0, attendu en 11/2027.
   - **Classe `Router` :** cette famille ne se produit pas. Elle est absente des 4 journaux de CI, la fiche est corrigée.
   - **`TemplateController` :** famille nouvellement relevée, appelée par `ShopBundle/routing.yml` de `sylius/sylius`, sans ticket amont.
   - **Lock inchangé :** il n'existait aucune version corrective à prendre.
2. **Résumé de la CI** (US-325) : `bin/ci-deprecation-report` lit les journaux d'événements des 4 morceaux PHPUnit (`--log-events-text`). Le job « Quality and smoke tests » affiche ainsi les dépréciations des dépendances et de la démo, sans seuil. Avant le correctif de la démo, le compte était de 324 dépréciations, toutes attribuées aux dépendances.
3. **Part de la démo réellement à 0** (US-325, décision de Thibaut du 2026-11-29) :
   - 15 dépréciations levées pendant la compilation du conteneur venaient de la démo : les limiteurs de `src/Demo` étaient injectés d'après le seul nom de leur paramètre (`$demo…Limiter`), alors que Symfony demande `#[Target]` depuis la 8.1. PHPUnit les comptait du côté des dépendances.
   - `#[Target('<limiteur>')]` est ajouté sur les 15 paramètres et gardé par `RateLimiterTargetTest`, une ligne par limiteur.
   - Après correctif, plus aucune dépréciation `Relying solely` en local. Les 5 tests fonctionnels des limiteurs passent (137 tests).
4. **Fixtures du plugin MCP** (US-326) :
   - **Cause :** la fixture `shop_user` de la suite `default` de Sylius (`random: 20`) tire les e-mails avec Faker, sans graine. Un doublon viole alors `uniq_7e82d5e6e7927c74`, l'index unique de `sylius_customer.email`. Environ 1 graine sur 20 000 le produit, par exemple la graine 11633.
   - **Correctif :** `random: 0`, sans retry ni test ignoré.
   - **Garde :** `DefaultFixturesSuiteTest`.
   - **CI de `main` du plugin :** verte (run 46275526044).

## Tâches techniques

| Tâche | PR | Statut |
|-------|----|--------|
| T-TECH-62-01 planification, sprint 61 clos | [#255](https://github.com/thibmonier/sylius-b2b-demo/pull/255) | Fait |
| T-TECH-62-02 (A-61-1 à A-61-3) règles 40 à 42 | [#255](https://github.com/thibmonier/sylius-b2b-demo/pull/255) | Fait |
| T-TECH-62-03 `compat-refresh`, `proof-refresh`, CI de `main`, relevé après déploiement | [#257](https://github.com/thibmonier/sylius-b2b-demo/pull/257) | Fait. CI de `main` verte après #256 (run 46300764590) et après #257 (run 46320880923) ; preuve à 370 fichiers de test |

## Écarts à signaler

1. **Écart à la règle 40 dans le rouge d'US-326.** Le job Symfony ^8.0 de la matrice s'est arrêté sur une erreur PHPStan qui existait déjà, avant PHPUnit. `getExtensionConfig()` était typé `mixed`, et la vérification locale n'avait été faite que sur la version par défaut de Symfony. Corrigé dans le vert par deux annotations `@var`.
2. **Écart à la règle 38 dans la première partie de #256.** Le vert (`74c0391`) et la doc (`99e1861`) sont partis en deux pushes au lieu d'un. Aucun run n'a été annulé. La deuxième partie (`7c57dc3` et `0544dac`) est partie en un seul push.
3. **15 dépréciations de la démo mal attribuées** par PHPUnit, parce qu'elles sont levées pendant la compilation du conteneur. Elles ont été repérées dans la note de l'agent et corrigées dans #256 sur décision de Thibaut. Le rapport de la CI ne sait toujours pas les rattacher seul à la démo (voir rétro).
4. **Règle 42 appliquée une fois :** le worker d'US-325 renvoyait sa notification de fin pendant qu'il attendait un travail de fond. Il a été arrêté, sa sortie gardée, et sa tâche reprise par l'orchestrateur.
5. **`ecs --fix` lancé sur tout l'arbre dans l'image Alpine.** Il a modifié `tests/Unit/Bin/RunTestsLockTest.php` (`\SIGTERM`, extension `pcntl` absente : piège déjà écrit dans `docs/tests-locaux.md`). La modification a été vue et annulée avant le commit, sans effet sur la PR.
6. **Comptes de dépréciations par morceau non comparables d'un run à l'autre.** PHPUnit les dédoublonne par test, et l'ajout d'un test a changé la répartition des morceaux : 333 au total sur `main` après #256, contre 324 avant. La preuve de la correction est l'absence du message `Relying solely`, pas le total.
7. **Restes locaux, non suivis par git :**
   - caches `var/cache-s325f` et `var/cache-s325sh2` (leur suppression m'a été refusée) ;
   - base de test `b2b_s325t` ;
   - journaux `var/tests-s325*.txt` et `var/ci-red-s325t.txt`.

Règles 38 à 42, vérifiées dans l'historique des PR :
- **Règle 38 :** respectée, sauf l'écart 2. Aucun run annulé sur #256, #257 ni MCP #19.
- **Règle 39 :** respectée. Chaque test ajouté a son rouge avant le correctif : `326541f` (`CiDeprecationReportTest`), `5427451` (`RateLimiterTargetTest`), MCP `317e88d` (`DefaultFixturesSuiteTest`).
- **Règle 40 :** respectée dans la démo ; un écart dans le plugin MCP (écart 1).
- **Règle 41 :** aucun échec de construction, donc rien à relancer.
- **Règle 42 :** appliquée une fois (écart 4).

## Retours du Product Owner (Thibaut, 2026-11-29)

- Les 15 dépréciations de la démo sont corrigées dans #256 plutôt que dans une nouvelle story (« tu peux faire dans #256 »).
- PR fusionnées : #255, #256 et #257 pour la démo, #19 pour le plugin MCP.

## Impact sur le backlog

Aucune story ajoutée. Une action de la rétro propose d'améliorer l'attribution du rapport de dépréciations (A-62-2).

## Hors sprint

- 2026-12-01 : relevé Railway par service (A-57-4), à la charge de Thibaut.
- 2026-12-05 : run planifié de `sylius-b2b-mcp-plugin` vert ([47499657851](https://github.com/thibmonier/sylius-b2b-mcp-plugin/actions/runs/47499657851)), US-326 passée à « done » le 2026-12-07.
- Familles amont à surveiller avant Symfony 9.0 : `RouteLoaderInterface` (`sylius/resource-bundle`) et `TemplateController` (`sylius/sylius`).

## Reste à faire

1. ~~Constater le run planifié du 2026-12-05, puis passer US-326 et T-326-02 à « done ».~~ Fait le 2026-12-07.
2. Planifier le sprint 63. Candidates : US-300 à US-302 (sondes métier, Must d'EPIC-22), US-322, US-320.
