# Rétrospective du sprint 66

**Directive fondamentale** : « Quoi que nous découvrions, nous comprenons et croyons sincèrement que chacun a fait du mieux qu'il pouvait, compte tenu de ce qu'il savait à ce moment-là, de ses compétences et capacités, des ressources disponibles et de la situation. »

Entrée principale : [sprint-review.md](./sprint-review.md). Bilan du sprint :
- 16 points sur 16 engagés (capacité 15), exécutés du 2026-12-14 au 2026-12-20 ;
- 16 dépôts touchés par les stories : la démo, le plugin de santé, les 5 plugins d'US-305 et les 10 d'US-334 (company-verification dans les deux) ;
- 15 releases sur GO de Thibaut : santé v0.9.0, 5 mineures d'US-305, 8 d'US-334, b2b-mcp v2.1.1 ;
- 10 PR de démo hors plan, dont 5 de sécurité ;
- deux issues ouvertes ou suivies chez Sylius (#19430, corrigée en un jour ; #19442, ouverte).

Format : ce qui a marché, ce qui a coûté, actions SMART (comme aux sprints 56 à 65).

## Suivi des actions du sprint 65

| ID | Appliquée ? | Preuve |
|----|-------------|--------|
| A-65-1 (consigne fixe des workers) | Oui | `project-management/worker-brief.md` version 2 (#299), citée à chaque lancement. Mesure tenue : aucune PR refaite. Deux premiers rouges invalides (health #36 sur PostgreSQL, company-verification #8 sur PHPStan PHP 8.2) ont été vus à la lecture du type d'échec et suivis d'un rouge valide avant le correctif |
| A-65-2 (sondes lancées sur les fixtures avant le tag) | Oui | Relevé du 2026-12-16 sur les fixtures de la démo (41 sondes), avertissements notés dans health #37 et décidés le 2026-12-17 avant la montée. Mesure tenue : aucune PR de correction de données après la montée en ^0.9 |
| A-65-3 (décisions écrites dans le tour) | Oui | Chaque décision est dans les notes du sprint 66 ou la mémoire de reprise. Celles des 15 et 16 décembre ont d'abord été notées en mémoire faute de PR démo libre, puis recopiées. Aucune question reposée |

## Ce qui a bien marché

- **A-65-2 a évité la PR de correction du sprint 65 :** les avertissements de commandes des fixtures étaient connus et décidés avant la production.
- **Les correctifs de sécurité ont été faits le jour même**, avec une seule PR de démo à la fois : fpdi, Symfony (85 avis), grid-bundle et mcp-server-plugin, Guzzle, semver, FrankenPHP et supercronic.
- **Le blocage par Sylius #19430 a été géré sans dette :** contournement isolé dans la démo, plugins non touchés, contournement retiré le lendemain avec Sylius 2.3.5 ; le test de non-régression reste.
- **Releases en lot :** 13 releases le 2026-12-17, toutes sur le commit de fusion, toutes vues sur Packagist, et la démo montée en une PR (#303).
- **Les relevés en production après chaque déploiement** (règle 37) ont confirmé les 41 sondes et les tâches planifiées de supercronic.

## Ce qui a coûté

- **Des avis publiés le jour même ont mis `main` au rouge, et une PR sans rapport en a hérité.** Cinq pourquoi :
  1. Pourquoi le premier run de #303 était-il rouge pour trois causes ? Il cumulait le test des sondes, un avis Guzzle et deux CVE de linux-libc-dev publiés le jour même.
  2. Pourquoi ces avis sont-ils arrivés dans une PR de montée de plugins ? L'audit et le scan d'image ne tournent que sur un push ou une PR : le premier run après la publication les attrape, quel que soit son sujet.
  3. Pourquoi n'étaient-ils pas connus avant ? La seule vérification planifiée est la veille du lundi, qui ne lance ni `composer audit` ni Trivy.
  4. Pourquoi est-ce gênant ? Le diagnostic mélange les causes, et la PR attend un correctif qui n'est pas le sien. Trois fois au sprint (#301, #302, #308), `main` est passé rouge sur l'audit après une fusion.
  5. **Cause racine :** aucune détection quotidienne des nouveaux avis sur `main`, indépendante des PR.
- **Les incompatibilités de Sylius avec ses dépendances se découvrent par hasard,** au run d'un plugin qui récupère des dépendances fraîches (ux-autocomplete 3.9.1, API Platform 5.1.0). Les contournements temporaires (sous-classe de #302, exclusion de #311) n'ont pas de suivi automatique : leur retrait repose sur la mémoire et une tâche bloquée.
- **Deux premiers rouges invalides** malgré la consigne A-65-1 : le worker n'avait lancé ni la base PostgreSQL de la matrice ni PHPStan en PHP 8.2 avant de pousser. Une heure de CI chacun.
- **Outillage local :** `git fetch` et `git push` en SSH refusés le 2026-12-18 (clé absente de l'agent), push fait en HTTPS.

## Actions (SMART), approuvées par Thibaut le 2026-12-20

| ID | Action | Responsable | Échéance | Mesure | Statut |
|----|--------|-------------|----------|--------|--------|
| A-66-1 | Lancer chaque jour sur `main` un run planifié de l'audit de dépendances (`composer audit`, `bin/audit-js-dependencies`) et du scan d'image (Trivy, CRITICAL), qui ouvre ou met à jour une issue quand il est rouge | orchestrateur | sprint 67 | un nouvel avis est vu sur `main` avant d'apparaître dans une PR sans rapport ; aucun premier run de PR rouge pour un avis de la veille | approuvée |
| A-66-2 | Ajouter à la veille du lundi une section « Contournements en attente » : chaque exclusion `conflict` de `composer.json` et chaque contournement, avec l'issue amont, son état, et la dernière version publiée du paquet amont | orchestrateur | sprint 67 | la levée de l'exclusion d'API Platform (T-TECH-66-04) est signalée par la veille, pas par la mémoire | approuvée |
| A-66-3 | Ajouter à la consigne des workers : avant le premier push d'un test non unitaire, le lancer sur la base de la matrice la plus éloignée de MySQL (PostgreSQL) et lancer PHPStan avec la version de PHP la plus basse de la matrice | orchestrateur | planification du sprint 67 | aucun premier rouge invalide au sprint 67 | approuvée |

## ROTI

**5/5**, donné par Thibaut le 2026-12-20.
