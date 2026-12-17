# Tableau du sprint 66 — Sondes de commandes et plugins B2B (lot 2), Rector dans les 33 plugins, SBOM vers Dependency-Track

> Vue mise à jour le 2026-12-17 depuis `.bmad/sprint-status.yaml` (`sprint-66`). À régénérer par `/bear-workflow:status --board` ; ne pas éditer à la main.

**Objectif** : le plugin de santé voit les commandes immobilisées, les paiements en échec et la dérive des paniers abandonnés, cinq plugins B2B de plus remontent leurs sondes, Rector tourne dans la CI des 33 plugins, et le SBOM de la démo part dans Dependency-Track à chaque push sur main.

| 🔲 À faire (1) | 🔄 En cours (2) | 👀 Review (0) | ✅ Fait (19) |
|-----------------|-----------------|---------------|-------------|
| T-TECH-66-03 |  |  | T-TECH-66-01 · T-TECH-66-02 |
|  |  |  | T-302-01 · T-302-02 · T-302-03 · T-302-04 · T-302-05 |
|  | T-305-07 |  | T-305-01 · T-305-02 · T-305-03 · T-305-04 · T-305-05 · T-305-06 |
|  |  |  | T-334-01 · T-334-02 · T-334-03 · T-334-04 |
|  | T-327-03 |  | T-327-01 · T-327-02 |

## Par story

| Story | Pts | Dépôt | Tâches | État |
|-------|-----|-------|--------|------|
| [US-302](tasks/US-302-tasks.md) | 5 | platform-health | 5/5 | ✅ Fait (#36, #37 ; v0.9.0 le 2026-12-17) |
| [US-305](tasks/US-305-tasks.md) | 5 | 5 plugins | 7/7 | ✅ Fait (5 releases le 2026-12-17, punchout après Sylius 2.3.5 ; 41 sondes en production) |
| [US-334](tasks/US-334-tasks.md) | 3 | 10 plugins | 4/4 | ✅ Fait (8 releases le 2026-12-17) |
| [US-327](tasks/US-327-tasks.md) | 3 | démo | 2/3 | 🔄 En cours (#300 fusionnée ; premier envoi en attente des secrets) |

## Par type

| Type | Faites | Heures |
|------|--------|--------|
| [BE] | 9/9 | 22 h/22 h |
| [DOC] | 3/4 | 3 h/4 h |
| [OPS] | 5/7 | 5,5 h/9 h |
| [TEST] | 2/2 | 6 h/6 h |

Points engagés : 16/15 (107 %) · Points faits : 0/16 · Tâches : 17/22 faites · Heures : 33,5 h/41 h
