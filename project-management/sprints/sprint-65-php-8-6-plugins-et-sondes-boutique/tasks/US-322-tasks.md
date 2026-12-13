# US-322 — Tests de bulk-actions sans saut lié aux fixtures : tâches

> Story : [US-322](../../../backlog/user-stories/US-322.md) · 2 points · Should · Dépôt : `sylius-bulk-actions-plugin` · En parallèle de la démo ; sa PR passe avant celle d'US-333 dans ce dépôt

| ID | Type | Contenu | Heures | Dépend de | Statut |
|----|------|---------|--------|-----------|--------|
| T-322-01 | [TEST] | Relevé des six helpers qui sautent (`AdminShipWithTrackingCodesTest:92`, `Integration/BulkActionProcessorTest:210`, `AdminCustomerBulkActionsTest:130`, `AdminOrderBulkActionsTest:179`, `:202`, `:264`) ; rouge : chaque `markTestSkipped` devient une assertion sur la donnée attendue, et la donnée est retirée avant le test si les fixtures de la CI la fournissent toujours ; rouge vu en CI par échec d'assertion (règle 26). Au-delà de 2 points mesurés : arrêt et redécoupage avec Thibaut | 2 h | — | 🔲 À faire |
| T-322-02 | [TEST] | Les helpers créent la donnée manquante (commande, paiement nouveau, expédition prête, clients avec et sans compte) ; `createReadyShipment()` d'US-319 réutilisé ; pas de doublon quand la donnée existe ; ni `markTestSkipped` ni retry | 3 h | T-322-01 | 🔲 À faire |
| T-322-03 | [OPS] | 20 exécutions locales dans Docker, vertes, 0 test ignoré ; matrice complète verte ; CI de `main` suivie après la fusion (règle 32) ; pas de release (tests seuls) | 1 h | T-322-02 | 🔲 À faire |

**Total** : 6 h.
