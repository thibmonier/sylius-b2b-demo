# US-328 — Journal `var/log/test.log` d'un morceau PHPUnit en échec : tâches

> Story : [US-328](../../../backlog/user-stories/US-328.md) · 1 point · Should · Dépôt : `sylius-b2b-demo` · Après T-TECH-63-03

| ID | Type | Contenu | Heures | Dépend de | Statut |
|----|------|---------|--------|-----------|--------|
| T-328-01 | [OPS] | Étape `if: failure()` après « PHPUnit with coverage » : copie de `var/log/test.log` dans `build/log/` si le fichier existe, sans faire échouer le job s'il manque, et mention dans le résumé du job. Rouge provoqué sur une branche jetable (test volontairement faux, jamais fusionné) : l'artefact `phpunit-shard-N` contient `log/test.log` ; lien du run noté dans la PR | 1,5 h | — | 🔲 À faire |
| T-328-02 | [OPS] | Run vert de la PR sans `log/` dans les artefacts, `bin/check-pinned-refs` et zizmor verts, CI de `main` suivie après la fusion | 0,5 h | T-328-01 | 🔲 À faire |

**Total** : 2 h. Pas de test PHPUnit ajouté : les règles 34 et 39 ne s'appliquent pas, et le rouge provoqué tient lieu de preuve.
