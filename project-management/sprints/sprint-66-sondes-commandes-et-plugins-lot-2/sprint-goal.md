# Sprint 66 — Sondes de commandes et plugins B2B (lot 2), Rector dans les 33 plugins, SBOM vers Dependency-Track

**Durée** : 2027-04-15 → 2027-04-29. C'est le créneau prévisionnel, comme pour les sprints 54 à 65. L'exécution réelle commence le 2026-12-14.
**Capacité** : 15 points + tâches techniques
**Engagement** : **16 points (4 stories), soit 107 % de la capacité**, + 3 tâches techniques. Périmètre choisi par Thibaut le 2026-12-14, dépassement assumé, comme les 107 % du sprint 64.

## Sprint Goal

Le plugin de santé voit les commandes immobilisées, les paiements en échec et la dérive des paniers abandonnés, cinq plugins B2B de plus remontent leurs sondes, Rector tourne dans la CI des 33 plugins, et le SBOM de la démo part dans Dependency-Track à chaque push sur `main`.

## Stories

| ID | Titre | Dépôt | Points | MoSCoW |
|----|-------|-------|--------|--------|
| [US-302](../../backlog/user-stories/US-302.md) | Sondes de flux de commandes | `sylius-platform-health-plugin` | 5 | Must |
| [US-305](../../backlog/user-stories/US-305.md) | Sondes des plugins B2B, lot 2 | 5 plugins | 5 | Should |
| [US-334](../../backlog/user-stories/US-334.md) | Rector dans `src/` et étape « Check Rector » | 10 plugins | 3 | Should |
| [US-327](../../backlog/user-stories/US-327.md) | SBOM de chaque push sur `main` envoyé à Dependency-Track | démo | 3 | Should |

## Décisions de cadrage (2026-12-14)

1. **Périmètre** : US-302, US-305, US-334 et US-327, choisies par Thibaut le 2026-12-14. Cela fait 16 points sur 15, et tout est engagé. La planification a été reprise après un plantage du terminal, et la question du périmètre a été reposée.
2. **Actions de la rétro du sprint 65** (ROTI 5) :
   - A-65-1 devient T-TECH-66-02 : une consigne fixe pour les workers, versionnée dans la démo ;
   - A-65-2 s'applique avant le tag v0.9.0 du plugin de santé (T-302-05) ;
   - A-65-3 est appliquée : chaque décision est écrite dans `.bmad/sprint-status.yaml` dans le tour où elle est prise.
3. **Seuils d'US-302 validés** :
   - commandes non expédiées au-delà de 3 jours, impayées au-delà de 30 jours (réglables) ;
   - paiements en échec : warning à partir de 3 échecs et 20 %, critical à partir de 5 et 50 % sur 24 h ;
   - paniers abandonnés : warning à une hausse de 15 points, avec au moins 20 paniers par fenêtre.
4. **US-305 : une sonde par dépôt**. Pour einvoice-transmission, la sonde porte sur la configuration seule (`einvoice.transmitter`), sans migration d'index.
5. **US-327 « code d'abord »** : le relevé du 2026-12-14 ne trouve aucun secret dans le dépôt, et l'essai du 2026-12-02 visait une instance locale de Dependency-Track. Le script, ses tests et l'étape de CI sont livrés avec l'envoi ignoré sans secrets. Le premier envoi attend que Thibaut crée les secrets avec une URL joignable depuis Internet. La story reste ouverte jusque-là.

## Découpage

| Tâche | Story | Type | Contenu | Heures |
|-------|-------|------|---------|--------|
| T-302-01 à 05 | US-302 | DOC, BE, TEST, OPS | [US-302-tasks.md](tasks/US-302-tasks.md) | 13 h |
| T-305-01 à 07 | US-305 | DOC, BE, OPS | [US-305-tasks.md](tasks/US-305-tasks.md) | 14 h |
| T-334-01 à 04 | US-334 | OPS, BE | [US-334-tasks.md](tasks/US-334-tasks.md) | 6 h |
| T-327-01 à 03 | US-327 | TEST, OPS, DOC | [US-327-tasks.md](tasks/US-327-tasks.md) | 5 h |
| T-TECH-66-01 | — | OPS | Sprint 65 clos, `current_sprint` passe à 66, sprint 66 planifié | 1 h |
| T-TECH-66-02 | — | DOC | **A-65-1** : consigne fixe des workers, versionnée dans la démo. Elle couvre le rouge par échec d'assertion avec l'API déclarée sans effet (règles 26 et 40), PHPStan, ECS et Rector en local, et les lignes d'attribution des commits et des PR. Elle est citée à chaque lancement de worker | 1 h |
| T-TECH-66-03 | — | OPS | **Dernière tâche** : `compat-refresh` puis `proof-refresh` relus, CI de `main` suivie, relevé `tmonier:health:check` après le dernier déploiement | 1 h |

**Total** : 41 h, dont 3 h faites à la planification : T-302-01, T-305-01 et T-TECH-66-01.

## Actions de Thibaut (hors capacité)

- **Fusion des PR** :
  - la PR d'US-302 et la PR de release v0.9.0 du plugin de santé ;
  - les 5 PR d'US-305 et jusqu'à 10 PR d'US-334 ;
  - les PR de la démo.
- **GO de tag** :
  - santé v0.9.0, après le relevé A-65-2 ;
  - les 5 releases mineures d'US-305 ;
  - les releases de correctif d'US-334.
- **Secrets `DEPENDENCY_TRACK_URL` et `DEPENDENCY_TRACK_API_KEY`**, avec une instance joignable depuis GitHub Actions, pour le premier envoi d'US-327.

## Contrainte d'exécution

- **Workers** : chaque lancement cite la consigne de T-TECH-66-02, donc T-TECH-66-02 passe avant le premier worker. Au plus 2 workers lancent des tests en même temps.
- **Plugin de santé, une PR à la fois** (`config/services.php` et `translations/` sont partagés) : US-302, puis la PR de release v0.9.0.
- **company-verification** : la PR d'US-334 passe avant celle d'US-305.
- **Démo, une PR à la fois** (pas de PR empilées), dans cet ordre :
  1. cette planification ;
  2. T-TECH-66-02 ;
  3. US-327 ;
  4. les montées des releases (santé `^0.9`, plugins d'US-305 et d'US-334) ;
  5. T-TECH-66-03.
- Le lock est écrit avec Composer 2.10.3. On n'ignore aucun avis de l'audit Composer.

## Ordre d'exécution

```mermaid
graph LR
    P[planification] --> W[T-TECH-66-02 consigne des workers]
    W --> D1[US-327 script et étape de CI]
    W --> H1[US-302 sondes de commandes]
    H1 --> H2[A-65-2 relevé sur les fixtures]
    H2 --> HR[santé v0.9.0 sur GO]
    W --> B305[US-305 cinq dépôts]
    W --> R1[T-334-01 relevé Rector]
    R1 --> R2[T-334-02 cinq dépôts]
    R1 --> R3[T-334-03 cinq dépôts]
    R2 --> B305
    B305 --> REL[releases sur GO]
    R3 --> REL
    D1 --> UP[montées dans la démo]
    REL --> UP
    HR --> UP
    UP --> F[T-TECH-66-03 relevé et preuve]
```

## Portes

- **Avant de commencer** : `main` de la démo est vert (run 49345984855 du 2026-12-14, commit 6aecca6).
- **Les règles 26 et 31 à 45 s'appliquent comme au sprint 65**, notamment :
  - le rouge vient d'un échec d'assertion vu en CI, et rien n'est poussé pendant son run ;
  - une ligne de test par ligne des tableaux de bornes ;
  - `proof.json` est rafraîchi quand un test est ajouté ;
  - PHPStan (versions de Symfony basse et haute), ECS, Rector et `proof-check` passent en local avant chaque push.
- **A-65-2** : avant le tag v0.9.0, le candidat est lancé sur les fixtures de la démo dans Docker. Les avertissements sont notés dans la PR de release et tranchés avant le tag. Attendu : `shop.orders_unpaid` sur les commandes réglées par encours.
- **Interdits sans Thibaut** : aucun tag sans son GO, aucune écriture en production sans son GO. Les fusions et Packagist restent à Thibaut.
