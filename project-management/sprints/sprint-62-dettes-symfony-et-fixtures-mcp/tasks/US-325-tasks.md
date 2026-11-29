# US-325 — Dépréciations de Symfony 8.2 venues des dépendances : tâches

> Story : [US-325](../../../backlog/user-stories/US-325.md) · 2 points · Should · Dépôt : `sylius-b2b-demo` · Après la fusion de la planification

| ID | Type | Contenu | Heures | Dépend de | Statut |
|----|------|---------|--------|-----------|--------|
| T-325-01 | [DOC] | Relevé amont des deux familles (`RouteLoaderInterface` → `#[AsRouteLoader]` ; classe `FrameworkBundle\Routing\Router`) : paquet et classe source, ticket ou PR amont, première version publiée qui corrige, ou « aucune » ; version de Symfony qui rendra chaque famille bloquante ; écrit dans la fiche | 2 h | — | 🔲 À faire |
| T-325-02 | [OPS] | Si une version corrective est compatible avec Sylius 2.3 : mise à jour ciblée avec Composer 2.10.3, diff du lock relu, nombre de dépréciations avant et après dans la PR. Sinon : famille listée avec la date du relevé | 1 h | T-325-01 | 🔲 À faire |
| T-325-03 | [OPS] [TEST] | Résumé de la CI : dépréciations comptées et séparées entre dépendances et démo (scénario 4) ; si un test est ajouté, son rouge est poussé avant (règles 39 et 40) | 2 h | T-325-01 | 🔲 À faire |

**Total** : 5 h.
