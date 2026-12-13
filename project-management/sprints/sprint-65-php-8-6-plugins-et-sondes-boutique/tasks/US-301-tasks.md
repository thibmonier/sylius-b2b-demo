# US-301 — Sondes de catalogue : tâches

> Story : [US-301](../../../backlog/user-stories/US-301.md) · 5 points · Must · Dépôt : `sylius-platform-health-plugin` · Après la PR d'US-300 (lecteur DBAL et contrat de la catégorie shop réutilisés)

| ID | Type | Contenu | Heures | Dépend de | Statut |
|----|------|---------|--------|-----------|--------|
| T-301-01 | [DOC] | Fiche US-301 écrite à la planification ; critères de la grille des produits filtrée relevés dans Sylius 2.2 et 2.3 | 1 h | — | 🔲 À faire |
| T-301-02 | [BE] | `CatalogReader` (DBAL) : produits activés sans prix sur un canal publié, sans image, sans stock ni réassort, comptés par canal ; plafond à 500 ; trois bases de la matrice | 4 h | T-301-01 | 🔲 À faire |
| T-301-03 | [BE] | Les 3 sondes, préfixe `shop.`, un résultat agrégé chacune (« 7 produits activés sans prix sur le canal B2B »), lien vers la grille des produits ; traductions et services | 3 h | T-301-02 | 🔲 À faire |
| T-301-04 | [TEST] | Tests unitaires, contrat de la catégorie complété, test d'intégration du SQL ; rouge vu en CI d'abord (règles 26 et 39) | 3 h | T-301-01 | 🔲 À faire |

**Total** : 11 h.
