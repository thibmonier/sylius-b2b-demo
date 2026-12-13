# Tableau du sprint 65 — PHP 8.6 et Rector dans la CI des plugins, sondes de boutique du plugin de santé

> Vue mise à jour le 2026-12-13 depuis `.bmad/sprint-status.yaml` (`sprint-65`). À régénérer par `/bear-workflow:status --board` ; ne pas éditer à la main.

**Objectif** : la CI des 33 plugins prouve PHP 8.6 et lance Rector, le plugin de santé contrôle la configuration de la boutique et le catalogue et gagne `--fail-on`, et aucune PR de la démo ne peut plus laisser `proof.json` en retard.

| 🔲 À faire (14) | 🔄 En cours (2) | 👀 Review (2) | ✅ Fait (6) |
|-----------------|-----------------|---------------|-------------|
| T-TECH-65-05 · T-TECH-65-06 |  | T-TECH-65-04 | T-TECH-65-01 · T-TECH-65-02 · T-TECH-65-03 |
| T-333-04 · T-333-05 | T-333-03 | T-333-02 | T-333-01 |
| T-322-02 · T-322-03 | T-322-01 |  |  |
|  |  |  | T-320-01 · T-320-02 |
| T-300-01 · T-300-02 · T-300-03 · T-300-04 |  |  |  |
| T-301-01 · T-301-02 · T-301-03 · T-301-04 |  |  |  |

## Par story

| Story | Pts | Dépôt | Tâches | État |
|-------|-----|-------|--------|------|
| [US-333](tasks/US-333-tasks.md) | 5 | 33 plugins | 1/5 | 🔄 En cours (redécoupée : US-334 au backlog) |
| [US-322](tasks/US-322-tasks.md) | 2 | bulk-actions | 0/3 | 🔄 En cours |
| [US-320](tasks/US-320-tasks.md) | 2 | platform-health | 2/2 | ✅ Faite (health #31) |
| [US-300](tasks/US-300-tasks.md) | 5 | platform-health | 0/4 | 🔲 Prête |
| [US-301](tasks/US-301-tasks.md) | 5 | platform-health | 0/4 | 🔲 Prête |

## Par type

| Type | Faites | Heures |
|------|--------|--------|
| [OPS] | 2/9 | 3 h/19 h |
| [BE] | 1/6 | 2 h/20 h |
| [TEST] | 2/6 | 4 h/15 h |
| [DOC] | 1/3 | 0,5 h/3 h |

Points engagés : 19/15 (127 %) · Points faits : 2/19 · Tâches : 6/24 faites · Heures : 9,5 h/57 h
