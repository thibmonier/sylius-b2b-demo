# US-305 — Sondes des plugins B2B (lot 2) : punchout-cxml, facturx/einvoice-transmission, company-verification, b2b-mcp : tâches

> Story : [US-305](../../../backlog/user-stories/US-305.md) · 5 points · Should · Dépôts : punchout-cxml, facturx, einvoice-transmission, company-verification, b2b-mcp · Une PR par dépôt, modèle `sylius-webhook-outbox-plugin` (US-304) ; dans company-verification, après la PR d’US-334

| ID | Type | Contenu | Heures | Dépend de | Statut |
|----|------|---------|--------|-----------|--------|
| T-305-01 | [DOC] | Fiche US-305 écrite à la planification ; une sonde par dépôt, tableau de cas aux bornes | 1 h | — | ✅ Fait |
| T-305-02 | [BE] | punchout-cxml : punchout.refused_requests (requêtes ≥ 400 sur 24 h, index created_at) ; suggest, chargement conditionnel, test de boot sans santé | 2 h | T-305-01 | 🔲 À faire |
| T-305-03 | [BE] | facturx : facturx.seller_settings (canal actif sans raison sociale ni SIREN/SIRET/TVA) ; suggest, chargement conditionnel, test de boot sans santé | 2 h | T-305-01 | 🔲 À faire |
| T-305-04 | [BE] | einvoice-transmission : einvoice.transmitter (NullInvoiceTransmitter alors que des factures sont journalisées), configuration seule ; suggest, test de boot sans santé | 2 h | T-305-01 | 🔲 À faire |
| T-305-05 | [BE] | company-verification : company_verification.unverified_backlog (entreprises non vérifiées depuis plus de 24 h) ; après la PR d'US-334 | 2,5 h | T-305-01, T-334-02 | 🔲 À faire |
| T-305-06 | [BE] | b2b-mcp : mcp.tool_errors (appels en erreur sur 24 h, index created_at) | 2 h | T-305-01 | 🔲 À faire |
| T-305-07 | [OPS] | Cinq releases mineures sur GO, démo montée, sondes vues sur la page de santé de la démo | 2,5 h | T-305-02 à 06 | 🔲 À faire |

**Total** : 14 h.
