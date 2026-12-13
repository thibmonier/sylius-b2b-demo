# US-300 — Sondes de configuration de boutique : tâches

> Story : [US-300](../../../backlog/user-stories/US-300.md) · 5 points · Must · Dépôt : `sylius-platform-health-plugin` · Après la PR d'US-320, avant celle d'US-301

| ID | Type | Contenu | Heures | Dépend de | Statut |
|----|------|---------|--------|-----------|--------|
| T-300-01 | [DOC] | Fiche US-300 écrite à la planification (Gherkin, DoD, résultat agrégé) ; routes d'administration et critères des grilles filtrées (canaux, moyens de paiement, méthodes de livraison, zones, taux de taxe) relevés dans Sylius 2.2 et 2.3 | 1,5 h | — | 🔲 À faire |
| T-300-02 | [BE] | Interface de lecture `ShopConfigurationReader` et implémentation DBAL (modèle `src/Data/DbalTableRowEstimator.php`) : requêtes agrégées, aucun chargement d'entités, compte plafonné à 500 ; SQL exécuté sur MySQL 8.4, MariaDB 11.4 et PostgreSQL 17 | 4 h | T-300-01 | 🔲 À faire |
| T-300-03 | [BE] | Sondes de `HealthCategory::Shop` : canal sans paiement, sans livraison, sans locale, sans devise, zone ou taxe manquante ; un résultat agrégé par sonde, détail par canal, `HealthActionLink` vers la grille ; traductions et déclaration dans `config/services.php` avec `->autoconfigure()` | 4 h | T-300-02 | 🔲 À faire |
| T-300-04 | [TEST] | Tests unitaires par sonde (lecteur factice), `ShopChecksContractTest`, test d'intégration qui exécute le SQL ; une ligne par cas ; rouge vu en CI d'abord (règles 26 et 39) | 3 h | T-300-01 | 🔲 À faire |

**Total** : 12,5 h.
