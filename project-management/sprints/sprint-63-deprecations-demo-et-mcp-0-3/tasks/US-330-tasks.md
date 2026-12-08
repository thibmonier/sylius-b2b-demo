# US-330 — Démo sur Sylius 2.3.4 : tâches

> Story : [US-330](../../../backlog/user-stories/US-330.md) · 1 point · Should · Dépôt : `sylius-b2b-demo` · Après US-329 (ajoutée le 2026-12-08 par Thibaut)

| ID | Type | Contenu | Heures | Dépend de | Statut |
|----|------|---------|--------|-----------|--------|
| T-330-01 | [OPS] | `sylius/sylius` 2.3.4 et `sylius/telemetry` ^1.1 avec Composer 2.10.3, audit vert ; télémétrie toujours absente en prod (`RemoveTelemetryServicesPass`, `TelemetryAbsentInProdTest`) ; si un service sort du préfixe `sylius.telemetry.`, test rouge vu en CI avant le correctif (règles 26 et 39) ; `bin/compat-refresh` relu | 2 h | US-329 | 🔲 À faire |
| T-330-02 | [OPS] | CI de `main` suivie après la fusion ; après le déploiement, relevé `tmonier:health:check` en lecture seule (règle 37) | 0,5 h | T-330-01 | 🔲 À faire |

**Total** : 2,5 h.
