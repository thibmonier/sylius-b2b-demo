# Tableau du sprint 65 — PHP 8.6 et Rector dans la CI des plugins, sondes de boutique du plugin de santé

> Vue mise à jour le 2026-12-14 depuis `.bmad/sprint-status.yaml` (`sprint-65`). À régénérer par `/bear-workflow:status --board` ; ne pas éditer à la main.

**Objectif** : la CI des 33 plugins prouve PHP 8.6 et lance Rector, le plugin de santé contrôle la configuration de la boutique et le catalogue et gagne `--fail-on`, et aucune PR de la démo ne peut plus laisser `proof.json` en retard.

| 🔲 À faire (0) | 🔄 En cours (0) | 👀 Review (0) | ✅ Fait (24) |
|-----------------|-----------------|---------------|-------------|
|  |  |  | T-TECH-65-01 · T-TECH-65-02 · T-TECH-65-03 · T-TECH-65-04 · T-TECH-65-05 · T-TECH-65-06 |
|  |  |  | T-333-01 · T-333-02 · T-333-03 · T-333-04 · T-333-05 |
|  |  |  | T-322-01 · T-322-02 · T-322-03 |
|  |  |  | T-320-01 · T-320-02 |
|  |  |  | T-300-01 · T-300-02 · T-300-03 · T-300-04 |
|  |  |  | T-301-01 · T-301-02 · T-301-03 · T-301-04 |

## Par story

| Story | Pts | Dépôt | Tâches | État |
|-------|-----|-------|--------|------|
| [US-333](tasks/US-333-tasks.md) | 5 | 33 plugins | 5/5 | ✅ Faite (33 CI de `main` vertes ; run du 2026-12-19 non attendu ; US-334 au backlog) |
| [US-322](tasks/US-322-tasks.md) | 2 | bulk-actions | 3/3 | ✅ Faite (bulk-actions #13) |
| [US-320](tasks/US-320-tasks.md) | 2 | platform-health | 2/2 | ✅ Faite (health #31) |
| [US-300](tasks/US-300-tasks.md) | 5 | platform-health | 4/4 | ✅ Faite (health #33) |
| [US-301](tasks/US-301-tasks.md) | 5 | platform-health | 4/4 | ✅ Faite (health #34) |

## Par type

| Type | Faites | Heures |
|------|--------|--------|
| [OPS] | 9/9 | 19 h/19 h |
| [BE] | 6/6 | 20 h/20 h |
| [TEST] | 6/6 | 15 h/15 h |
| [DOC] | 3/3 | 3 h/3 h |

Points engagés : 19/15 (127 %) · Points faits : 19/19 · Tâches : 24/24 faites · Heures : 57 h/57 h
