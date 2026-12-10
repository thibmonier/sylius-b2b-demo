# US-315 — Plugins : traiter les PR Dependabot ouvertes : tâches

> Story : [US-315](../../../backlog/user-stories/US-315.md) · 3 points · Should · Dépôts : plugins avec une PR Dependabot ouverte · Avec US-331, une PR par dépôt quand les deux s'appliquent

| ID | Type | Contenu | Heures | Dépend de | Statut |
|----|------|---------|--------|-----------|--------|
| T-315-01 | [OPS] | Relevé à jour des PR Dependabot ouvertes. Veille du 2026-12-07 : 9 PR. Six portent sur phpunit, dans quick-order, company-accounts, facturx, order-hold, digital-product-passport et platform-health. Trois portent sur `tmonier/sylius-platform-health-plugin` ^0.7, dans purchase-approval, trade-credit et webhook-outbox. Le tableau de la fiche d'US-315 est mis à jour | 0,5 h | — | 🔲 À faire |
| T-315-02 | [BE] | Contraintes phpunit élargies (`^10.5 \|\| … \|\| ^13.4` selon le PHP minimal du plugin) dans la PR d'US-331 du même dépôt, ou dans une PR à soi ; tests adaptés si une API a été retirée ; matrice complète verte | 3 h | T-315-01, T-331-02 du même dépôt | 🔲 À faire |
| T-315-03 | [OPS] | PR `platform-health` ^0.7 : CI relue, proposée à la fusion ou corrigée ; PR Dependabot remplacées fermées avec un renvoi, ou règle `ignore` si Dependabot les rouvre | 1,5 h | T-315-01 | 🔲 À faire |

**Total** : 5 h.
