# US-309 — Historique de santé : tâches

> Story : [US-309](../../../backlog/user-stories/US-309.md) · 5 points · Must · Dépôts : `sylius-platform-health-plugin` (T-309-01 à 04, release v0.7.0 sur GO), puis `sylius-b2b-demo` (T-309-05)

| ID | Type | Contenu | Heures | Dépend de | Statut |
|----|------|---------|--------|-----------|--------|
| T-309-01 | [DB] [TEST] | Entité `HealthRecord` et mapping XML, table `tmonier_platform_health_record` (`identifier`, `category`, `status`, `recorded_at`, index identifiant + date) ; migration du plugin ; configuration `history.retention_days` (30, minimum 1) ; tests rouges du tableau de cas | 3 h | — | ✅ Done |
| T-309-02 | [BE] [TEST] | Commande `tmonier:health:record` : mesure sans cache, une ligne par sonde à la même date, écriture DBAL, purge au-delà de `retention_days` ; sonde en exception relevée `unknown` ; base injoignable : code 1 ; bornes J-30 et J-31 | 3 h | T-309-01 | ✅ Done |
| T-309-03 | [FE-WEB] [TEST] | Frise de 30 cases dépliée sous chaque sonde : pire statut du jour, case « aucun relevé », texte par case, rendu serveur sans JavaScript ; traductions ; 403 sans le rôle sur la page et le composant | 4 h | T-309-01 | ✅ Done |
| T-309-04 | [DOC] | README EN/FR : section « Historique », cron conseillé (horaire), rétention ; CHANGELOG `[Unreleased]`, puis PR de release v0.7.0 (règle 30) | 1 h | T-309-02, T-309-03 | ✅ Done |
| T-309-05 | [OPS] [TEST] | Démo en `^0.7` : `--dump-sql` de production relevé en lecture seule et écrit dans la fiche avant le premier test (règle 35) ; ligne horaire `tmonier:health:record` dans `docker/crontab` et son battement (17 commandes) ; migration du plugin au preDeploy ; test de la page (frise présente) ; `proof.json` (règle 34) | 3 h | release v0.7.0, US-324 fusionnée | ✅ Done |

**Total** : 14 h.

## Suivi

- T-309-01 à T-309-04 : faites dans `sylius-platform-health-plugin` (PR #26, release v0.7.0 par la PR #27).
- T-309-05 : PR de la démo `feature/t-309-05-historique` ; relevé de production `--dump-sql` écrit dans la fiche (règle 35), cron horaire `tmonier:health:record` (minute 10) et battement (17 commandes), table d'historique exclue de la purge de la remise à zéro de 03:00, migration prise par le `preDeploy` existant (le plugin ajoute son espace de noms de migrations ; la démo n'écrit aucun `IF NOT EXISTS`), tests de la page.

## Fin de tâche

- Rouges vus en CI sur la matrice du plugin et dans la démo (règles 26 et 39).
- Après déploiement de la démo : relevé `tmonier:health:check --format=json` noté dans la PR de suivi (règle 37), frise vue sur la page avec au moins un relevé.

## Relevés après déploiement (2026-11-29, lecture seule)

- Premier déploiement de `3f74520` (`4324f85b`) en échec à la construction de l'image : `composer install` sort en 19, l'archive de `tmonier/sylius-platform-health-plugin` v0.7.0 téléchargée « is not a zip archive » (incident passager : la même adresse répond `200 application/zip`, l'image de la CI s'est construite). Production restée sur `fa535908`. Redéploiement sur GO de Thibaut : `92722a06`, en succès.
- 11:14:59 : migration `Version20261128120000` exécutée au preDeploy ; table `tmonier_platform_health_record` présente, vide.
- 11:15:35 : `tmonier:health:check --format=json` : `warning`, 23 sondes ; `environment.symfony_version` ok ; `environment.opcache` warning (SAPI CLI) ; `scheduled_tasks.heartbeat` warning (`tmonier:health:record` jamais lancée, attendu avant 12:10).
- 12:13:17 : après le relevé de 12:10 (11:10 UTC), 23 lignes pour 23 sondes (statuts `ok` et `warning`) ; `tmonier:health:check` : `scheduled_tasks.heartbeat` ok (« Les 17 tâches planifiées déclarées ont réussi à leur rythme ») ; seul non-ok : `environment.opcache` (SAPI CLI).
- Page `/admin/platform-health` de la démo : toutes les catégories en OK ; « Historique, 30 derniers jours » déplié sous `scheduled_tasks.heartbeat` : 29 cases « aucun relevé » et la case du jour (`warning`, la sonde relevée à 12:10 avant le premier battement de `tmonier:health:record`).
