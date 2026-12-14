# US-333 — Plugins : PHP 8.6 et Rector dans la CI des 33 dépôts : tâches

> Story : [US-333](../../../backlog/user-stories/US-333.md) · 5 points · Should · Dépôts : 33 plugins · En parallèle de la démo ; au plus 2 workers qui testent en même temps

| ID | Type | Contenu | Heures | Dépend de | Statut |
|----|------|---------|--------|-----------|--------|
| T-333-01 | [OPS] | Relevé avant toute PR : `SyliusLabs/BuildTestAppAction@v4.3.1` accepte-t-elle `php_version: 8.6` (branche jetable d'un plugin, supprimée ensuite) ; `rector process --dry-run` dans Docker dans les 33 dépôts, liste de ceux où Rector propose un changement. Si l'action refuse 8.6 : arrêt et signalement à Thibaut (scénario « blocage en amont ») | 2 h | — | ✅ Fait |
| T-333-02 | [OPS] | PR `ci/php-8-6`, 16 premiers dépôts : ligne `include` PHP 8.6 / Symfony ^8.0 / Sylius ~2.3 / mysql et étape « Check Rector » après ECS (modèle erp-flatfile), autres combinaisons inchangées ; PHPStan Symfony bas et haut, ECS et Rector en local (règles 43 et 44) | 5 h | T-333-01 | ✅ Fait |
| T-333-03 | [OPS] | Même chose pour les 17 dépôts restants ; bulk-actions après la fusion de la PR d'US-322 | 5 h | T-333-01 | ✅ Fait |
| T-333-04 | [BE] | Corrections côté plugin (8.6 ou Rector dans `src/`) : une ligne de test par cas, rouge vu en CI d'abord (règles 26 et 39), sans baseline ni `ignoreErrors` ; au-delà de 3 dépôts à corriger, arrêt et redécoupage avec Thibaut ; release sur GO seulement si `src/` change | 3 h | T-333-02, T-333-03 | ✅ Fait |
| T-333-05 | [OPS] | CI de `main` suivie après chaque fusion (règle 32) ; run planifié du 2026-12-19 vert dans les 33 dépôts, avec la ligne 8.6 | 0,5 h | T-333-02, T-333-03, T-333-04 | ✅ Fait (CI de `main` verte dans les 33 dépôts ; run du 2026-12-19 non attendu, décision de Thibaut du 2026-12-14) |

**Total** : 15,5 h.
