# US-348 — Page des plugins : versions de Packagist, retard visible : tâches

> Story : [US-348](../../../backlog/user-stories/US-348.md) · 3 points · Should · Dépôt : `sylius-b2b-demo` · Après US-335 (même fichier `VersionsReport.php`)

| ID | Type | Contenu | Heures | Dépend de | Statut |
|----|------|---------|--------|-----------|--------|
| T-348-01 | [OPS] | Rattrapage déjà fait par T-TECH-66-03 (#312, 2026-12-20) : pages des plugins et de compatibilité vues en production face à Packagist, écarts relevés | 0,5 h | — | 🔲 À faire |
| T-348-02 | [BE] | Section de veille « Plugins en retard sur Packagist » : version de `proof.json` face à la dernière stable, commande de rafraîchissement, pré-publications ignorées, Packagist injoignable dit sans conclure « à jour » ; une ligne de test par scénario, rouge vu en CI d'abord | 3 h | US-335 | 🔲 À faire |
| T-348-03 | [DOC] | Règle de release écrite là où la convention de montée est documentée : la PR de montée d'un plugin rafraîchit aussi `proof.json` et `compatibility.json` (`--only=slug`) | 1 h | — | 🔲 À faire |

**Total** : 4,5 h.
