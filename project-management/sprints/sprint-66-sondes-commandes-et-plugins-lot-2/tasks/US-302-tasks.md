# US-302 — Sondes de flux de commandes : commandes immobilisées, paiements en échec, impayés, taux de paniers abandonnés : tâches

> Story : [US-302](../../../backlog/user-stories/US-302.md) · 5 points · Must · Dépôt : `sylius-platform-health-plugin` · Une PR, puis la PR de release v0.9.0 sur GO (A-65-2 avant le tag)

| ID | Type | Contenu | Heures | Dépend de | Statut |
|----|------|---------|--------|-----------|--------|
| T-302-01 | [DOC] | Fiche US-302 écrite à la planification ; grilles des commandes et des paiements relevées (filtres state, channel) | 1 h | — | ✅ Fait |
| T-302-02 | [BE] | OrderFlowReader (DBAL) : commandes payées non expédiées, impayées, paiements en échec sur 24 h, taux d'abandon sur deux fenêtres de 24 h ; plafond à 500 ; trois bases de la matrice | 4 h | T-302-01 | 🔲 À faire |
| T-302-03 | [BE] | Les 4 sondes shop., résultat agrégé et lien vers la grille filtrée ; options orders.unshipped_after_days et orders.unpaid_after_days (entier ≥ 1) ; traductions et services | 3 h | T-302-02 | 🔲 À faire |
| T-302-04 | [TEST] | Tests unitaires (une ligne par borne), contrat de la catégorie, intégration du SQL ; rouge vu en CI d'abord | 3 h | T-302-01 | 🔲 À faire |
| T-302-05 | [OPS] | A-65-2 : candidat lancé sur les fixtures de la démo, avertissements notés dans la PR de release ; README, CHANGELOG ; v0.9.0 sur GO, démo en ^0.9 | 2 h | T-302-03, T-302-04 | 🔲 À faire |

**Total** : 13 h.
