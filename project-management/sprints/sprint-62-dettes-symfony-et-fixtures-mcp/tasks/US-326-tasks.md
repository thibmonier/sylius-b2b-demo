# US-326 — Test instable de `sylius-b2b-mcp-plugin` sous postgres:17 : tâches

> Story : [US-326](../../../backlog/user-stories/US-326.md) · 2 points · Should · Dépôt : `sylius-b2b-mcp-plugin` · Dès le début, en parallèle de la démo

| ID | Type | Contenu | Heures | Dépend de | Statut |
|----|------|---------|--------|-----------|--------|
| T-326-01 | [TEST] | Enquête bornée à 4 h : journal du run 46126198673 (bb53950), reproduction dans Docker sous postgres:17, fixture ou test qui produit le doublon et requête qui viole `uniq_7e82d5e6e7927c74`, écrits dans la fiche | 4 h | — | ✅ Done (cause en 1 h environ) |
| T-326-02 | [TEST] | Rouge vu en CI sur la matrice (graine qui produit le doublon), correctif déterministe sans retry ni test ignoré, 20 exécutions locales vertes sous postgres:17 et MySQL, CI planifiée de `main` verte | 2 h | T-326-01 | ✅ Done (run planifié [47499657851](https://github.com/thibmonier/sylius-b2b-mcp-plugin/actions/runs/47499657851) du 2026-12-05 vert) |

**Total** : 6 h.

## Fin de tâche

- Si l'enquête dépasse 4 h sans cause établie : arrêt, constat écrit dans la fiche, décision de Thibaut.
