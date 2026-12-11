# Sprint 64 — Plugins au vert sous PHPStan 2.4, PR Dependabot des plugins et dépréciations de la démo

**Durée** : 2027-03-18 → 2027-04-01. C'est le créneau prévisionnel, comme pour les sprints 54 à 63. L'exécution réelle commence le 2026-12-10.
**Capacité** : 15 points + tâches techniques
**Engagement** : **16 points (4 stories), soit 107 % de la capacité** (11 points à la planification, US-313 ajoutée le 2026-12-11) + 5 tâches techniques, dont deux faites à la planification. Périmètre choisi par Thibaut le 2026-12-10 : US-331 et US-332 décidées à la revue du sprint 63, US-315 ajoutée parce qu'elle touche les mêmes dépôts qu'US-331.

## Sprint Goal

Le `main` des 16 plugins rouges repasse au vert sous PHPStan 2.4, les PR Dependabot ouvertes des plugins sont fusionnées ou fermées avec une raison, et la démo ne lève plus aucune dépréciation qui nomme une de ses classes.

## Stories

| ID | Titre | Dépôt | Points | MoSCoW |
|----|-------|-------|--------|--------|
| [US-331](../../backlog/user-stories/US-331.md) | Plugins : `main` de nouveau vert après PHPStan 2.4 (16 dépôts) | 16 plugins | 5 | Should |
| [US-315](../../backlog/user-stories/US-315.md) | Plugins : traiter les PR Dependabot ouvertes | 9 plugins | 3 | Should |
| [US-332](../../backlog/user-stories/US-332.md) | Démo : les 69 dépréciations de la démo corrigées | `sylius-b2b-demo` | 3 | Should |
| [US-313](../../backlog/user-stories/US-313.md) | Montée de la démo vers PHP 8.6 sur FrankenPHP 1.14 (ajoutée le 2026-12-11) | `sylius-b2b-demo` | 5 | Should |

## Décisions de cadrage (2026-12-10)

1. **Périmètre** : US-331, US-332 (revue du sprint 63) et US-315, soit 11 points. C'est le choix de Thibaut du 2026-12-10.
2. **Actions A-63-1 à A-63-3**, approuvées le 2026-12-10 (ROTI du sprint 63 : 5) :
   - A-63-1 devient la règle 44 ci-dessous ;
   - A-63-2 devient la tâche T-TECH-64-03 ;
   - A-63-3 devient la tâche T-TECH-64-04.
3. **US-331 et US-315 vont ensemble, dépôt par dépôt** : quand un plugin a les deux, une seule PR à soi corrige PHPStan et élargit la contrainte phpunit. La PR Dependabot est ensuite fermée avec un renvoi.
4. **US-332 est mesurée d'abord** (T-332-01) : au-delà de 3 points après le relevé des familles, la tâche s'arrête et le redécoupage se fait avec Thibaut.
5. **Hors sprint** : US-327 attend toujours les secrets Dependency-Track.
6. **US-313 ajoutée le 2026-12-11** (choix de Thibaut, « Sprint 64, en plus ») : l'issue de veille #280 dit les deux verrous de l'ADR-0021 levés. 16 points sur 15 (107 %). Elle passe après T-TECH-64-04 et avant T-TECH-64-05, dans la file unique de la démo.

## Découpage

| Tâche | Story | Type | Contenu | Heures |
|-------|-------|------|---------|--------|
| T-331-01 à 04 | US-331 | OPS, BE, TEST | [US-331-tasks.md](tasks/US-331-tasks.md) | 10 h |
| T-315-01 à 03 | US-315 | OPS, BE | [US-315-tasks.md](tasks/US-315-tasks.md) | 5 h |
| T-332-01 à 03 | US-332 | DOC, TEST, BE, OPS | [US-332-tasks.md](tasks/US-332-tasks.md) | 6 h |
| T-313-01 à 07 | US-313 | OPS, BE, TEST, DOC | [US-313-tasks.md](tasks/US-313-tasks.md) | 11,5 h |
| T-TECH-64-01 | — | OPS | Sprint 63 clos (`status: done`), `current_sprint` passe à 64, sprint 64 planifié | 1 h |
| T-TECH-64-02 | — | DOC | **A-63-1** : règle 44 (Rector en local avant le push) | 0,5 h |
| T-TECH-64-03 | — | TEST | **A-63-2** : l'issue de veille signale une CVE corrigée par Debian mais absente de l'image de `main`. Mesurer d'abord la source (scan Trivy de l'image publiée ou `apt list --upgradable` dans l'image), puis une section du rapport de veille, une ligne de test par cas, le rouge vu en CI avant le correctif | 3 h |
| T-TECH-64-04 | — | TEST | **A-63-3** : la section « main rouge » de `PluginsWatchSection` donne, pour chaque plugin, l'étape en échec et la date du premier run rouge. Une ligne de test par cas, le rouge vu en CI avant le correctif | 2 h |
| T-TECH-64-05 | — | OPS | **Dernière tâche** : `compat-refresh` puis `proof-refresh` relus, CI de `main` suivie, relevé `tmonier:health:check` après le dernier déploiement | 1 h |

**Total** : 40 h (28,5 h à la planification, 11,5 h pour US-313), dont 1,5 h faites à la planification (T-TECH-64-01 et T-TECH-64-02).

## Actions de Thibaut (hors capacité)

- **Fusion des PR des plugins** (jusqu'à 16 dépôts) et fermeture des PR Dependabot remplacées, si je ne peux pas les fermer moi-même.
- **GO de release** d'un plugin, seulement si `src/` change (pas de release pour un correctif limité aux tests ou à la CI).
- **Secrets Dependency-Track** dans le dépôt de la démo, quand il le souhaite, pour planifier US-327.

## Contrainte d'exécution

- **Plugins** : US-331 et US-315 en parallèle de la démo dès le début. Au plus 2 workers lancent des tests en même temps.
- **Démo, une PR à la fois** (pas de PR empilées), dans cet ordre :
  1. cette planification ;
  2. US-332 ;
  3. T-TECH-64-03 ;
  4. #279 (`proof.json` après #278), puis Symfony 8.2.1 et `css-what` 8.1.0 dans le lock ;
  5. T-TECH-64-04 ;
  6. US-313 (PHP 8.6), une seule PR ;
  7. T-TECH-64-05.
- Lock écrit avec Composer 2.10.3. On n'ignore aucun avis de l'audit Composer : `policy.advisories.block` reste actif.

## Ordre d'exécution

```mermaid
graph LR
    P[planification] --> S332[US-332 dépréciations de la démo]
    S332 --> T03[T-TECH-64-03 correctifs Debian dans la veille]
    T03 --> T04[T-TECH-64-04 main rouge : étape et date]
    T04 --> T05[T-TECH-64-05 relevé et preuve]
    R1[T-331-01 relevé des 16 plugins] --> R2[T-331-02 PHPStan 2.4, une PR par dépôt]
    R1 --> R3[T-331-03 courriels en trop]
    D1[T-315-01 relevé des PR Dependabot] --> R2
    R2 --> D2[T-315-02 contraintes phpunit élargies]
    D2 --> D3[T-315-03 PR Dependabot fusionnées ou fermées]
    R2 --> R4[T-331-04 CI de main et run planifié]
    R3 --> R4
```

## Portes

- **Avant de commencer** : `main` de la démo est vert.
- **Après chaque fusion** : la CI de `main` est suivie (règle 32).
- **Rouge valide** (règle 26) : un échec d'assertion vu en CI, dans le run du SHA poussé, sur les suites unitaire et non unitaire. La démo est comprise.
- **Tableaux de cas** : une ligne de test par ligne (règle 33).
- **Preuve** : une PR de la démo qui ajoute ou retire un fichier `*Test.php` embarque `proof.json` rafraîchi (règle 34).
- **Schéma** : lire le `--dump-sql` de production avant une story de schéma, et pas de `IF NOT EXISTS` sans test de la table préexistante (règles 35 et 36).
- **Après chaque déploiement de la démo** : le relevé `tmonier:health:check --format=json` est noté dans la PR de suivi (règle 37).
- **Pendant le run du rouge** : rien n'est poussé. Le vert et les commits de suivi sont regroupés en un seul push quand c'est possible (règle 38).
- **Tout test ajouté**, y compris une garde de configuration, a son commit rouge poussé avant le correctif (règle 39).
- **Avant de pousser un rouge** : PHPStan, ECS et la migration complète passent en local dans Docker. Le run du rouge ne montre que des échecs d'assertion, sans erreur SQL, PHPStan ou ECS (règle 40).
- **Échec de construction Railway** : si `composer install` signale une archive illisible (« is not a zip archive »), la construction est relancée une fois sans GO. La relance est tracée dans la PR de suivi, avec le délai entre l'échec et la reprise. Toute autre écriture en production demande le GO de Thibaut (règle 41).
- **Worker qui boucle** : un worker qui renvoie deux fois de suite le même rapport est arrêté. Sa sortie est gardée et l'orchestrateur reprend sa tâche (règle 42).
- **Plugin à matrice Symfony** : avant de pousser un rouge, PHPStan passe sur la version de Symfony la plus basse et sur la plus haute de la matrice (règle 43, A-62-3).
- **Rector avant chaque push** : `vendor/bin/rector process --dry-run` passe en local dans Docker, avec son code de sortie lu, en plus de PHPStan et ECS (règle 31). Cela vaut pour la démo et pour chaque plugin dont la CI lance Rector (règle 44, A-63-1).
- **Interdits sans Thibaut** : aucun tag sans son GO, aucune écriture en production sans son GO. Les fusions et Packagist restent à Thibaut.
