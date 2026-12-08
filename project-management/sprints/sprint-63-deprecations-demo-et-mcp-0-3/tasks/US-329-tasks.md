# US-329 — Démo sur le serveur MCP de Sylius 0.3 : tâches

> Story : [US-329](../../../backlog/user-stories/US-329.md) · 2 points · Should · Dépôt : `sylius-b2b-demo` · Après la release d'US-275 (T-275-03) et la fusion d'US-328

| ID | Type | Contenu | Heures | Dépend de | Statut |
|----|------|---------|--------|-----------|--------|
| T-329-01 | [TEST] | Test qui échoue en nommant le fichier resté sur `/_mcp` (scénario « Ancien point d'entrée »), rouge vu en CI avant le correctif ; `proof.json` rafraîchi si un `*Test.php` est ajouté | 1,5 h | T-275-03 | 🔄 En cours |
| T-329-02 | [BE] | `sylius/mcp-server-plugin ^0.3` et la nouvelle version du plugin b2b-mcp (Composer 2.10.3, audit vert) ; `/mcp/shop` dans `config/routes/sylius_mcp_server.yaml`, `demo_hardening.yaml`, `demo_channel_access.yaml`, `McpGuideController` et `config/demo/*.yaml` ; refus sans autorisation inchangé ; ajustements Host/Origin ou protocole révélés par la CI | 3 h | T-329-01 | 🔲 À faire |
| T-329-03 | [OPS] | CI de `main` suivie après la fusion ; après le déploiement, en lecture seule : `tmonier:health:check` et refus du point d'entrée sans autorisation | 0,5 h | T-329-02 | 🔲 À faire |

**Total** : 5 h.
