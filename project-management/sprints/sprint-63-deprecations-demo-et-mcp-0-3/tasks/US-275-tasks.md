# US-275 — Serveur MCP de Sylius 0.3, plugin b2b-mcp : tâches

> Story : [US-275](../../../backlog/user-stories/US-275.md) · 2 points (redécoupée le 2026-12-07) · Should · Dépôt : `sylius-b2b-mcp-plugin`, dès le début · La démo suit dans [US-329](US-329-tasks.md)

| ID | Type | Contenu | Heures | Dépend de | Statut |
|----|------|---------|--------|-----------|--------|
| T-275-01 | [DOC] | **Mesure bornée à 3 h**, écrite dans la fiche : dernière version de `sylius/mcp-server-plugin` 0.3.x et ses contraintes (`symfony/mcp-bundle`, `mcp/sdk`) ; changements d'API de `mcp/sdk` 0.3 → 0.9 qui touchent `HiddenToolsRegistry`, `B2bToolLoader`, `Mcp\Schema\Tool` des 9 outils, `McpEndpoint` et `DEFAULT_ENDPOINT_PATH` ; audit Composer vert avec `policy.advisories.block`. **Au-delà de 3 points : arrêt et redécoupage avec Thibaut** | 3 h | — | ✅ Done (2026-12-07 : ≈ 4 points mesurés, redécoupage décidé par Thibaut) |
| T-275-02 | [BE] [TEST] | Plugin b2b-mcp : `sylius/mcp-server-plugin ^0.3`, `mcp/sdk` à la version exigée ; rouge vu en CI avant l'adaptation (règles 26 et 39), PHPStan sur Symfony `^7.4` et `^8.0` avant de le pousser (règle 43) ; matrice verte ; 10 outils (`Tool` et `$title`), `HiddenToolsRegistry` sur la nouvelle `RegistryInterface`, décoration de `mcp.server.sylius_shop.registry` au lieu de `mcp.registry`, `B2bToolLoader` sans `isManual`, point d'entrée par défaut `/mcp/shop` lu dans `mcp.servers.sylius_shop.http.path` ; tests fonctionnels (OAuth, Host/Origin, protocole 2026-07-28) ; README FR/EN, CLAUDE.md et CHANGELOG à jour | 8 h | T-275-01 | 🔲 À faire |
| T-275-03 | [OPS] | PR de release du plugin (CHANGELOG), fusionnée par Thibaut ; tag et release GitHub sur son GO ; Packagist par Thibaut | 0,5 h | T-275-02 | 🔲 À faire |

**Total** : 11,5 h, dont 3 h faites (T-275-01).

## Fin de tâche

- La release du plugin (T-275-03) débloque [US-329](US-329-tasks.md), la partie démo.
