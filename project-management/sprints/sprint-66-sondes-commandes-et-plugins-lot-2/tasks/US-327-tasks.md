# US-327 — Chaîne d'approvisionnement : SBOM de chaque push sur main envoyé à Dependency-Track : tâches

> Story : [US-327](../../../backlog/user-stories/US-327.md) · 3 points · Should · Dépôt : `sylius-b2b-demo` · « Code d’abord » (décision du 2026-12-14) : le premier envoi attend les secrets

| ID | Type | Contenu | Heures | Dépend de | Statut |
|----|------|---------|--------|-----------|--------|
| T-327-01 | [TEST] | bin/dependency-track-upload et DependencyTrackUploadTest (une ligne par scénario, sans réseau) ; rouge vu en CI d'abord | 3 h | — | 🔲 À faire |
| T-327-02 | [OPS] | Étape du job Image scan and SBOM, push sur main seulement ; actions figées, zizmor vert | 1 h | T-327-01 | 🔲 À faire |
| T-327-03 | [DOC] | durcissement-demo.md et proof.json ; premier envoi confirmé par Thibaut quand les secrets existent | 1 h | T-327-02 | 🔲 À faire |

**Total** : 5 h.
