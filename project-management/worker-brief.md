# Consigne fixe des workers de développement

> **Version 3 — 2026-12-20** (A-66-3, rétro du sprint 66) : ajoute l'étape 5 avant le premier push d'un test non unitaire. Version 2 du 2026-12-15 (A-65-1).
> L'orchestrateur **cite ce fichier et sa version** dans chaque lancement de worker, au lieu de réécrire la consigne. Un changement de consigne passe par une PR sur ce fichier, avec une nouvelle version.

## Dépôt et branche

- Lire le dépôt cible avec `git remote get-url origin` avant toute commande `gh -R` (A-53-4).
- Travailler seulement dans son worktree. Créer la branche avec `--no-track`. Pousser explicitement avec `git push origin HEAD:<branche>`, puis vérifier le `headRefOid` de la PR (A-50-1).
- Faire `git fetch` et vérifier la branche courante avant chaque commit.
- Toutes les commandes PHP passent par Docker.

## Avant chaque push (règles 31, 40, 43, 44, 45)

Lancer ces commandes en local, dans Docker, et lire le **code de sortie** de chacune :

1. `vendor/bin/phpstan analyse`. Dans un plugin à matrice Symfony, le lancer sur la version **la plus basse** et sur **la plus haute** de la matrice (règle 43).
2. `vendor/bin/ecs check`. Formater avec `--fix` avant de commiter, car un échec ECS en CI n'est pas un rouge valide.
3. `vendor/bin/rector process --dry-run`, dans la démo et dans chaque plugin dont la CI lance Rector (règle 44).
4. Dans la démo seulement : `php bin/proof-check`, sur l'hôte, avant chaque push et après chaque rebase (règle 45).
5. **Avant le premier push d'un test non unitaire** (A-66-3) : le lancer aussi sur **PostgreSQL** quand la matrice en contient, et lancer PHPStan avec la version de **PHP la plus basse** de la matrice. Au sprint 66, deux premiers rouges ont été des erreurs vues seulement sur ces lignes (PostgreSQL, PHP 8.2).

Une erreur PHPStan n'est « préexistante » que si elle apparaît aussi sur le dernier run de `main`. Sinon, elle est à corriger dans la story, comme toute erreur dans un fichier que la story modifie.

## Rouge, puis vert (règles 26, 39, 40)

1. **Déclarer l'API sans effet** : classes, méthodes et services dont le test a besoin existent et compilent, mais renvoient une valeur neutre (`0`, `[]`, `null`, `ok`). Rien d'autre.
2. Écrire les tests du comportement attendu, **une ligne par ligne du tableau de cas** (règle 33).
3. Lancer les tests en local : ils doivent échouer **sur des assertions seulement**. Une erreur PHP, SQL, de classe absente, de PHPStan ou d'ECS n'est pas un rouge valide (règle 40).
4. Commiter l'API sans effet et les tests, pousser, puis **s'arrêter** et rendre la main avec le SHA et les échecs attendus. Tout test ajouté a son commit rouge poussé, y compris une garde de configuration (règle 39).
5. Pendant le run du rouge, rien n'est poussé (règle 38).
6. L'orchestrateur lit le run du SHA poussé et vérifie le **type** de chaque échec avant d'annoncer le rouge (A-65-1). Le rouge vaut sur toute la matrice, suites unitaire et non unitaire (règle 26).
7. Le correctif part ensuite, en un seul push quand c'est possible.

## Commits et PR

- Commits au format Conventional Commits : `<type>(<scope>): <description>`, sujet de 72 caractères au plus.
- **Chaque message de commit se termine par** les lignes d'attribution que donne l'orchestrateur au lancement, sans en ajouter ni en retirer. La forme actuelle :

  ```
  Co-Authored-By: Claude Opus 5.5 <noreply@anthropic.com>
  Claude-Session: <URL de la session>
  ```

- **Chaque description de PR se termine par** :

  ```
  🤖 Generated with [Claude Code](https://claude.com/claude-code)

  <URL de la session>
  ```

- Un commit ou une PR sans ces lignes est refait avant la revue.

## Interdits

- Aucune fusion, aucun tag, aucune release, aucun push forcé.
- Aucune modification d'un autre dépôt que celui de la tâche.
- Aucune écriture en production.
- Aucun secret dans le code, les journaux, les résumés de job ou les comptes rendus.

## Compte rendu

- Moins de 50 mots : le SHA poussé, les échecs attendus (ou le run vert), et ce qui reste à faire.
- Un worker qui renverrait deux fois de suite le même compte rendu est arrêté. L'orchestrateur reprend alors la tâche (règle 42).
