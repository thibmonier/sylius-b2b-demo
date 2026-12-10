# US-332 — Démo : les 69 dépréciations de la démo corrigées : tâches

> Story : [US-332](../../../backlog/user-stories/US-332.md) · 3 points · Should · Dépôt : `sylius-b2b-demo` · Première PR de la démo après la planification

| ID | Type | Contenu | Heures | Dépend de | Statut |
|----|------|---------|--------|-----------|--------|
| T-332-01 | [DOC] | Relevé des familles (message, classe `App\`, nombre), à partir des journaux d'événements de PHPUnit produits en local dans Docker (`--log-events-text`) ; récupérer les artefacts de la CI demande l'accord de Thibaut. Le relevé est consigné dans la fiche. Au-delà de 3 points, arrêt et redécoupage avec Thibaut | 1 h | — | 🔲 À faire |
| T-332-02 | [BE] | Corrections par famille ; chaque garde ajoutée a une ligne de test par cas (règle 33) et son rouge vu en CI avant le correctif (règles 26 et 39) ; `proof.json` rafraîchi (règle 34) ; PHPStan, ECS et Rector en local (règles 31 et 44) | 3,5 h | T-332-01 | 🔲 À faire |
| T-332-03 | [OPS] | Part de la démo à 0 dans le résumé de `main` après la fusion ; CI de `main` suivie (règle 32) ; relevé `tmonier:health:check` après le déploiement (règle 37) | 1,5 h | T-332-02 | 🔲 À faire |

**Total** : 6 h.
