# US-320 — `tmonier:health:check --fail-on=warning|critical` : tâches

> Story : [US-320](../../../backlog/user-stories/US-320.md) · 2 points · Could · Dépôt : `sylius-platform-health-plugin` · Première PR du plugin de santé (avant US-300 et US-301)

| ID | Type | Contenu | Heures | Dépend de | Statut |
|----|------|---------|--------|-----------|--------|
| T-320-01 | [TEST] | Les 5 scénarios en cas de test : unitaires dans `tests/Unit/Console/HealthCheckCommandTest.php`, codes de sortie dans `tests/Integration/Console/HealthCheckCommandTest.php` ; une ligne par cas (règle 33) ; rouge vu en CI sur toute la matrice (règle 26) | 2 h | — | 🔲 À faire |
| T-320-02 | [BE] | Option `--fail-on` validée par `refusedChoice()` (code 3, valeurs acceptées listées) ; seuil passé à `src/Console/Verdict.php` ; sans l'option, contrat inchangé (`warning`) ; README (codes de sortie) et CHANGELOG | 2 h | T-320-01 | 🔲 À faire |

**Total** : 4 h.
