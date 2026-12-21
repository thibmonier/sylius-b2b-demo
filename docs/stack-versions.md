# Veille hebdomadaire des versions du socle

> **US-239** : Automatisation de la veille des versions du socle de la démo (Composer, npm, Docker, GitHub Actions).

## Fonctionnement

Chaque **lundi à 09:00 UTC**, le workflow `.github/workflows/stack-versions-weekly.yml` :

1. Exécute `bin/stack-versions-report` pour générer un rapport Markdown
2. Crée ou met à jour une issue GitHub « Veille des versions — semaine YYYY-WW »
3. Applique le label `dependencies` à l'issue

Le rapport compare les versions installées aux dernières publiées et regroupe les mises à jour par type (correctif, mineur, majeur).

## Sections du rapport

### 📦 Dépendances Composer

Dépendances directes en retard, groupées par type de mise à jour :
- **Patch** (1.2.3 → 1.2.4) : corrections de bugs
- **Minor** (1.2.0 → 1.3.0) : nouvelles fonctionnalités compatibles
- **Major** (1.0.0 → 2.0.0) : breaking changes possibles

Pour chaque montée majeure, un brouillon de story est généré avec :
- La contrainte bloquante identifiée par `composer why-not`
- Les risques potentiels
- Les critères de fin

### 📦 Dépendances npm

Même structure que Composer, pour les dépendances JavaScript du projet.

### Exclusions volontaires

`config/demo/version-watch-ignore.json` liste, par écosystème (`composer`, `npm`, `docker`), les paquets laissés de côté sur décision : motif, story, et échéance facultative. Un paquet exclu n'est ni listé comme mise à jour ni source de brouillon de story ; il figure avec son motif dans la sous-section « Mises à jour volontairement ignorées ». Sans `until`, la décision est définitive ; avec `until`, l'exclusion cesse de s'appliquer le lendemain de la date et le paquet réapparaît dans la veille.

### 🩹 Contournements en attente

A-66-2 : chaque contournement en attente d'un correctif amont est décrit dans `config/demo/workarounds.json` (sujet, paquets exclus par `conflict`, motif, issue amont, paquet amont, tâche de levée). La section donne l'état de l'issue (via `gh`) et la dernière version stable du paquet amont sur Packagist face à la version installée. Une issue fermée demande de lever le contournement ; une version amont plus récente demande de vérifier si elle corrige ; un état illisible est dit « inconnu », jamais « ouverte ». Un `conflict` de `composer.json` absent du fichier est signalé comme non documenté.

### 📦 Plugins en retard sur Packagist

US-348 : pour chaque plugin publié de `config/demo/plugins.yaml`, la version affichée par `config/demo/proof.json` face à la dernière version stable de Packagist (les bêtas et RC ne comptent pas). Un retard donne les commandes `php bin/proof-refresh --only=slug` et `php bin/compat-refresh --only=slug`, à passer dans une PR de la démo. Packagist injoignable : la section le dit, sans conclure « à jour ».

### 🐳 Images Docker

Images lues dans les fichiers qui les déclarent (US-335) : `docker/Dockerfile` (`ARG …_IMAGE=`, `FROM`, `COPY --from=`, sans les étapes internes) et les `image:` de `.github/workflows/ci.yaml`, avec leur tag réel. Aucun registre n'est interrogé : Dependabot suit déjà `docker/` chaque semaine.
- **Images en retard** : une PR Dependabot ouverte les monte, son numéro est donné
- **Images à jour selon Dependabot** : aucune PR Dependabot ouverte ne les monte
- **Images non figées** : déclarées sans empreinte `@sha256`, à figer (références figées)
- Fichier introuvable ou illisible : la section dit « Images non relevées », sans conclure qu'elles sont à jour
- **Images volontairement ignorées** : avec justification, lues dans `config/demo/version-watch-ignore.json` (voir aussi `.github/dependabot.yml`)

### 🔄 PR Dependabot ouvertes

Liste des PR Dependabot en attente de fusion. Les PR mineures et correctives vertes peuvent être fusionnées directement.

### 📝 Brouillons de stories pour montées majeures

Pour chaque montée majeure bloquée par une contrainte (Sylius, PHPUnit, MySQL), un brouillon de story prêt à coller au backlog.

### 🧩 Plugins

Depuis le 2026-11-03, la veille couvre aussi **tous les dépôts de plugins et de packs** listés dans `config/demo/plugin-repositories.json`. Pour chacun, la section indique :
- les dépôts dont `main` est **rouge** (un check run en échec sur le dernier commit) : à réparer en premier, sinon aucune PR ne passe ;
- les PR Dependabot **prêtes à merger** : mineure ou corrective, CI vert ;
- les PR **majeures ou groupées** : décision ou story (une majeure reste majeure même verte) ;
- les PR mineures ou correctives **rouges ou en cours** : relancer une fois (tests instables connus), puis diagnostiquer.

Le type se lit dans le titre de la PR (« from X to Y ») ; avant 1.0, une montée mineure compte comme majeure.

Tous les plugins suivent la même configuration Dependabot que la démo : écosystèmes en `weekly`, mineures et correctives groupées, cooldown de 7 jours. Le contrôle `dependabot` de `bin/plugin-supply-chain` l'impose, et `bin/plugin-supply-chain apply DIR --write` réécrit un fichier non conforme.

## Règle de traitement hebdomadaire

1. **Chaque lundi**, l'issue de la semaine est créée ou mise à jour automatiquement
2. **PR Dependabot mineures et correctives vertes** : fusion directe (GO permanent sur la démo **et les plugins**)
3. **Cases cochées dans l'issue** : Thibaut les convertit en stories au backlog
4. **Montées majeures** : analyse de la contrainte bloquante, décision au cas par cas

## Déclenchement manuel

Le workflow peut aussi être déclenché manuellement via l'onglet « Actions » de GitHub :

```
Actions → Weekly stack versions report → Run workflow
```

Utile pour tester le workflow ou générer un rapport hors calendrier.

## Script `bin/stack-versions-report`

Le script CLI génère le rapport Markdown en interrogeant :
- `composer outdated --direct --format=json` pour les dépendances PHP
- `npm outdated --json` pour les dépendances JavaScript
- `gh pr list --state open --json number,title,author` pour les PR Dependabot
- `composer why-not <package> <version>` pour identifier les contraintes bloquantes

Le script est testé unitairement (`tests/Unit/Stack/VersionsReportTest.php`) et utilisable en local :

```bash
bin/stack-versions-report
```

## Sécurité

- **Permissions minimales** : le workflow a uniquement `issues: write` et `contents: read`
- **Aucun secret** : seul le `GITHUB_TOKEN` fourni par GitHub Actions est utilisé
- **Actions épinglées** : toutes les actions GitHub sont épinglées par SHA (US-208)
- **Aucun détail sensible** : l'issue publique ne contient aucune information sensible (pas de seuils, pas de routes admin, pas de secrets)

## Références

- **US-239** : `project-management/backlog/user-stories/US-239.md`
- **Workflow** : `.github/workflows/stack-versions-weekly.yml`
- **Script** : `bin/stack-versions-report`
- **Classe de support** : `src/Demo/Stack/VersionsReport.php`
- **Tests** : `tests/Unit/Stack/VersionsReportTest.php`
- **Configuration Dependabot** : `.github/dependabot.yml`
