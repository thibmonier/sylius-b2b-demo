# US-331 — Plugins : `main` de nouveau vert après PHPStan 2.4 : tâches

> Story : [US-331](../../../backlog/user-stories/US-331.md) · 5 points · Should · Dépôts : 16 plugins · En parallèle de la démo, avec US-315 dans les mêmes dépôts

| ID | Type | Contenu | Heures | Dépend de | Statut |
|----|------|---------|--------|-----------|--------|
| T-331-01 | [OPS] | Relevé par dépôt : erreurs PHPStan 2.4.0 (fichier, identifiant), version de Rector verrouillée ou installée en CI, combinaisons de matrice touchées ; tableau dans la fiche d'US-331 | 1,5 h | — | 🔲 À faire |
| T-331-02 | [BE] | Une PR par dépôt : corrections PHPStan sans baseline ni `ignoreErrors` ajoutés ; Rector monté si la CI plante comme dans la démo ; PHPStan sur Symfony bas et haut (règle 43), Rector et ECS en local (règles 31 et 44) ; un test rouge en CI d'abord si une erreur révèle un vrai défaut (règles 26 et 39) | 6 h | T-331-01 | 🔲 À faire |
| T-331-03 | [TEST] | quote-request et registration-approval : cause des courriels en trop (2 ou 3 au lieu de 0) ; correctif sur la cause, sans assouplir l'assertion | 2 h | T-331-01 | 🔲 À faire |
| T-331-04 | [OPS] | CI de `main` suivie après chaque fusion (règle 32) ; run planifié suivant vert dans les 16 dépôts | 0,5 h | T-331-02, T-331-03 | 🔲 À faire |

**Total** : 10 h.
