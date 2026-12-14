# Revue du sprint 65 — PHP 8.6 et Rector dans la CI des plugins, sondes de boutique du plugin de santé

**Date** : 2026-12-14. Sprint exécuté du 2026-12-13 au 2026-12-14. Le créneau prévu allait du 2027-04-01 au 2027-04-15.

**Objectif** : la CI des 33 plugins prouve PHP 8.6 et lance Rector, le plugin de santé contrôle la configuration de la boutique et le catalogue et gagne `--fail-on`, et aucune PR de la démo ne peut plus laisser `proof.json` en retard.

**Objectif atteint, avec un périmètre Rector redécoupé.**
- **PHP 8.6 :** les 33 plugins ont une ligne PHP 8.6 / Symfony ^8.0 / Sylius ~2.3 dans leur matrice, et leur dernier build de `main` est vert (vérifié le 2026-12-14). `compat-refresh` l'affiche sur la page Compatibilité (#295).
- **Rector :** l'étape « Check Rector » tourne dans 23 workflows. Les 10 dépôts où Rector changerait `src/` sont passés à [US-334](../../backlog/user-stories/US-334.md) (3 points, backlog), sur décision de Thibaut du 2026-12-13 (règle d'arrêt d'US-333).
- **Plugin de santé v0.8.0**, tagué sur GO de Thibaut le 2026-12-14 : `--fail-on` (US-320), 6 sondes de configuration de boutique (US-300), 3 sondes de catalogue (US-301). En production : 32 sondes, dont 9 `shop.*`.
- **`proof.json` :** l'étape « Published proof is up to date » bloque maintenant les PR (#289). Aucun run de `main` du sprint n'a échoué sur elle.
- **Chiffres :** 19 points « done » sur 19 engagés (capacité 15, engagement à 127 %). 24 tâches sur 24, 57 h estimées.
- **US-333 close sans attendre le run planifié du 2026-12-19**, sur décision de Thibaut du 2026-12-14 : les 33 CI de `main` vertes avec la ligne 8.6 valent preuve.
- **Production :**
  - tous les déploiements du sprint ont réussi (#288 à #295) ;
  - `app:demo:reset` lancé sur GO de Thibaut le 2026-12-14, pour charger la photo de BATT-001 (`DEMO_RESET_OK`, 41,6 s) ;
  - dernier relevé `tmonier:health:check`, le 2026-12-14 après #295 : 30 `ok` et 2 `warning`, `environment.opcache` (SAPI CLI de `railway ssh`) et `shop.products_out_of_stock` (13 ruptures voulues, US-198, choix de Thibaut).

## Stories

| Story | Points | PR | Rouge prouvé en CI | Statut |
|-------|--------|----|--------------------|--------|
| [US-333](../../backlog/user-stories/US-333.md) PHP 8.6 et Rector dans la CI des 33 plugins | 5 | 33 PR `ci/php-8-6` ; quick-order #16 (fixture) | quick-order #16 : 49129709828 (assertion) | **Done** (Rector `src/` → US-334) |
| [US-322](../../backlog/user-stories/US-322.md) tests de bulk-actions sans saut lié aux fixtures | 2 | bulk-actions #13 | 49124485436 (8 jobs, assertions) | **Done** |
| [US-320](../../backlog/user-stories/US-320.md) `tmonier:health:check --fail-on` | 2 | platform-health #31 (refaite après #30) | 49119287748 (assertions seules) | **Done** |
| [US-300](../../backlog/user-stories/US-300.md) sondes de configuration de boutique | 5 | platform-health #33 | 49127914365 (assertions seules) | **Done** |
| [US-301](../../backlog/user-stories/US-301.md) sondes de catalogue | 5 | platform-health #34 | 49148141413 (12+12 échecs, 0 erreur) | **Done** |

**Livré : 19/19 points.** Vélocité : 19. Vélocités précédentes : 16 au sprint 64, 6 au sprint 63, 4 au sprint 62.

## Démonstration

1. **PHP 8.6 dans les plugins** (US-333) :
   - `SyliusLabs/BuildTestAppAction` v4.3.1 installe PHP 8.6 sans changement (relevé T-333-01 sur une branche jetable) ;
   - le seul échec révélé par 8.6 est venu après fusion, sur le `main` de quick-order : une commande de fixture tirait au hasard la variante QO-TEE-XL-RED, sans prix. La fixture de catalogue est maintenant chargée avant les commandes (#16) ;
   - Rector appliqué dans `tests/` des dépôts concernés, dans leur PR `ci/php-8-6`.
2. **bulk-actions** (US-322) : les six helpers qui sautaient faute de données créent maintenant leurs commandes, paiements, expéditions et clients. 0 saut dans la suite non unitaire ; couverture 93,84 % (89,88 % avant).
3. **`--fail-on`** (US-320) : `tmonier:health:check --fail-on=critical` ne sort en erreur que sur un résultat critique ; sans option, le comportement reste celui d'avant (`warning`). Valeur inconnue : code 3, valeurs acceptées listées.
4. **Sondes de boutique** (US-300) : canal sans moyen de paiement, sans méthode de livraison, sans locale, sans devise ; zone de taxe et taux de taxe en deux sondes (`shop.tax_zone`, `shop.tax_rates`). Un résultat agrégé par sonde (question 4 de l'EPIC-22), avec les canaux touchés et un lien vers la grille.
5. **Sondes de catalogue** (US-301) : produits activés sans prix, sans image, sans stock. Sylius n'a pas de drapeau de réassort : un produit est en rupture quand aucune de ses variantes activées n'est non suivie ou avec du stock disponible. Au-delà de 500, le détail cite les canaux sans leur compte.
6. **Les sondes sur la démo :** le premier relevé a trouvé 1 produit sans image (BATT-001, créé hors du catalogue CSV) et 13 produits en rupture. BATT-001 a reçu une photo Pexels (#294, Heru Dharma, crédit sur la page des photos) ; les 13 ruptures sont gardées, c'est le statut « rupture » que la démo doit montrer (US-198).

## Tâches techniques

| Tâche | PR | Statut |
|-------|----|--------|
| T-TECH-65-01 planification, sprint 64 clos | [#288](https://github.com/thibmonier/sylius-b2b-demo/pull/288) | Fait |
| T-TECH-65-02 (A-64-1) règle 45, `proof-check` sur l'hôte avant chaque push | [#288](https://github.com/thibmonier/sylius-b2b-demo/pull/288) | Fait |
| T-TECH-65-03 (A-64-1) étape `proof-check` bloquante sur PR | [#289](https://github.com/thibmonier/sylius-b2b-demo/pull/289) | Fait. Rouge 49116811970 (1 assertion), vert 49117584757 |
| T-TECH-65-04 les six montées de l'issue #280 | [#290](https://github.com/thibmonier/sylius-b2b-demo/pull/290) | Fait. Issue #280 fermée le 2026-12-13 |
| T-TECH-65-05 plugin de santé v0.8.0 dans la démo | [#293](https://github.com/thibmonier/sylius-b2b-demo/pull/293) | Fait. `PlatformHealthDemoTest` passe de 23 à 32 sondes : rouge 49238067187, vert 49239202743 |
| T-TECH-65-06 `compat-refresh`, `proof-refresh`, CI de `main`, relevé après déploiement | [#295](https://github.com/thibmonier/sylius-b2b-demo/pull/295) | Fait. CI de `main` verte (run 49304698192), relevé du 2026-12-14 ci-dessus |

Hors plan :
- [#294](https://github.com/thibmonier/sylius-b2b-demo/pull/294), photo de BATT-001 (rouge 49244894848, vert 49245976225), puis `app:demo:reset` en production sur GO ;
- Dependabot [#291](https://github.com/thibmonier/sylius-b2b-demo/pull/291) (`actions/setup-node` 7.2.0) et [#292](https://github.com/thibmonier/sylius-b2b-demo/pull/292) (Mailpit v1.34.1) ;
- platform-health #35, release v0.8.0.

## Écarts à signaler

1. **US-320 faite deux fois :** la PR #30 du worker avait un rouge fait d'erreurs (« The "--fail-on" option does not exist ») et non d'échecs d'assertion (règles 26 et 40), et ses commits n'avaient pas les lignes d'attribution. Fermée et refaite en #31 sur décision de Thibaut, environ 1 h perdue.
2. **`main` de quick-order rouge en PHP 8.6 après fusion :** la PR était verte, `main` ne l'était pas. La cause est une fixture tirée au hasard, pas PHP 8.6 ; corrigée par #16 avec son rouge. Même famille que US-319 au sprint 63.
3. **CI de la démo rouge une fois sur `main`** (6edadd0, run 49240307555) : seul le téléchargement de l'image de zizmor sur ghcr.io a échoué (`EOF`). Le run suivant (a7aaecc) est vert. Incident d'infrastructure, aucun correctif.
4. **Avertissements découverts après le déploiement :** les nouvelles sondes ont été lues sur les données de la démo seulement après la montée en v0.8.0. Il a fallu une PR de plus (#294) et une remise à zéro de production. Le premier run de #293 a aussi échoué : `PlatformHealthDemoTest` fixait le nombre de sondes à 23.
5. **US-333 close avant le run planifié,** sur décision de Thibaut. Le run du 2026-12-19 reste à lire : un rouge y serait une régression nouvelle, traitée au sprint suivant.
6. **Couverture du plugin de santé marquée « périmée » sur la page Preuve :** le commit de release (CHANGELOG seul) n'a pas de run de CI. Elle se mettra à jour au prochain run de `main` du plugin.

Règles vérifiées dans l'historique des PR :
- **Règles 26, 39 et 40 :** respectées sur toutes les PR fusionnées. Le seul écart, #30, a été refait (écart 1).
- **Règle 32 :** CI de `main` suivie après chaque fusion, démo et plugins.
- **Règle 37 :** relevé en lecture seule après chaque déploiement de la démo.
- **Règle 38 :** aucun push pendant un run rouge en cours.
- **Règles 43 et 44 :** PHPStan sur Symfony bas et haut, et Rector en local, avant chaque push.
- **Règle 45 :** `proof-check` sur l'hôte avant chaque push de la démo ; aucun run de `main` rouge sur « Published proof is up to date ».

## Retours du Product Owner (Thibaut)

- 2026-12-13 : périmètre à 19 points (127 %), tous engagés ; résultat agrégé par sonde (question 4 de l'EPIC-22) ; US-320 refaite ; US-333 scindée, US-334 au backlog.
- 2026-12-14 : GO du tag v0.8.0 ; fixtures corrigées pour la photo, ruptures gardées ; photo Pexels ; GO de la remise à zéro de production ; US-333 close sans attendre le run planifié.
- Hors sprint, 2026-12-13 : mode Serverless activé sur 9 services Railway de quatre autres projets (la démo reste toujours active).

## Impact sur le backlog

| Action | Story | Description |
|--------|-------|-------------|
| Ajoutée | [US-334](../../backlog/user-stories/US-334.md) | Plugins : changements Rector dans `src/` et étape « Check Rector » (10 dépôts), 3 points, Should |
| Décidée | EPIC-22, question 4 | Un résultat agrégé par sonde, identifiants stables |

## Reste à faire

1. Lire le run planifié des plugins du 2026-12-19 : il doit être vert dans les 33 dépôts, ligne 8.6 comprise.
2. Planifier le sprint 66. Candidates : US-334 (Rector dans `src/` des 10 plugins), US-302 et la suite de l'EPIC-22, US-327 (dès que les secrets Dependency-Track sont créés).
