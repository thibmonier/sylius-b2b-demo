# US-336 — Spike sécurité des transactions : tâches

> Story : [US-336](../../../backlog/user-stories/US-336.md) · 3 points · Must · Dépôt : `sylius-b2b-demo` (analyse) · Aucun code livré

| ID | Type | Contenu | Heures | Dépend de | Statut |
|----|------|---------|--------|-----------|--------|
| T-336-01 | [DOC] | Fiche US-336 écrite à la planification | 1 h | — | ✅ Fait |
| T-336-02 | [DOC] | Existant sourcé et daté : Symfony (`login_throttling`, RateLimiter, `NotCompromisedPassword`, événements de sécurité), Sylius 2.3 (comptes clients, gardes de `sylius_shipment`), Sylius Plus (fonctions publiques), écosystème (double authentification, scoring) | 2 h | T-336-01 | 🔲 À faire |
| T-336-03 | [DOC] | Géolocalisation (GeoLite2 locale, service externe, report) et appareil connu (cookie signé, empreinte, position de la CNIL) : options et recommandation | 1,5 h | T-336-01 | 🔲 À faire |
| T-336-04 | [DOC] | Rapport `project-management/analysis/`, réponses proposées aux questions 1 à 5 de l'EPIC-24, décisions de Thibaut consignées, fiches US-337 et US-341 écrites | 1,5 h | T-336-02, T-336-03 | 🔲 À faire |

**Total** : 6 h.
