# US-275 — Serveur MCP de Sylius 0.3 : tâches

> Story : [US-275](../../../backlog/user-stories/US-275.md) · 3 points · Should · Dépôts : `sylius-b2b-mcp-plugin` (dès le début), puis `sylius-b2b-demo` (après la version du plugin)

| ID | Type | Contenu | Heures | Dépend de | Statut |
|----|------|---------|--------|-----------|--------|
| T-275-01 | [DOC] | **Mesure bornée à 3 h**, écrite dans la fiche : dernière version de `sylius/mcp-server-plugin` 0.3.x et ses contraintes (`symfony/mcp-bundle`, `mcp/sdk`) ; changements d'API de `mcp/sdk` 0.3 → 0.9 qui touchent `HiddenToolsRegistry`, `B2bToolLoader`, `Mcp\Schema\Tool` des 9 outils, `McpEndpoint` et `DEFAULT_ENDPOINT_PATH` ; audit Composer vert avec `policy.advisories.block`. **Au-delà de 3 points : arrêt et redécoupage avec Thibaut** | 3 h | — | 🔲 À faire |
| T-275-02 | [BE] [TEST] | Plugin b2b-mcp : `sylius/mcp-server-plugin ^0.3`, `mcp/sdk` à la version exigée ; rouge vu en CI avant l'adaptation (règles 26 et 39), PHPStan sur Symfony `^7.4` et `^8.0` avant de le pousser (règle 43) ; matrice verte ; README FR/EN, CLAUDE.md et CHANGELOG à jour (point d'entrée, mcp-bundle) | 5 h | T-275-01 | 🔲 À faire |
| T-275-03 | [OPS] | PR de release du plugin (CHANGELOG), fusionnée par Thibaut ; tag et release GitHub sur son GO ; Packagist par Thibaut | 0,5 h | T-275-02 | 🔲 À faire |
| T-275-04 | [BE] [TEST] | Démo : `sylius/mcp-server-plugin ^0.3` et la nouvelle version du plugin b2b-mcp (Composer 2.10.3) ; point d'entrée servi dans `config/routes/sylius_mcp_server.yaml`, `demo_hardening.yaml`, `demo_channel_access.yaml`, `McpGuideController` et `config/demo/*.yaml` ; test qui échoue en nommant le fichier resté sur `/_mcp`, rouge d'abord ; refus sans autorisation inchangé ; `proof.json` rafraîchi si un `*Test.php` est ajouté ; vérification en production après déploiement (lecture seule) | 4 h | T-275-03, US-328 | 🔲 À faire |

**Total** : 12,5 h.

## Fin de tâche

- Si la mesure dépasse 3 h ou 3 points : arrêt, constat écrit dans la fiche, décision de Thibaut.
- La PR de la démo n'est pas ouverte avant la publication de la version du plugin (scénario « Contrainte oubliée »).
