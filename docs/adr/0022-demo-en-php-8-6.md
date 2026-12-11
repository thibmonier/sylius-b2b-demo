# ADR-0022 — Démo en PHP 8.6 sur FrankenPHP 1.14, veille tournée vers PHP 8.7

- **Statut** : Accepté (2026-12-11) — remplace l'[ADR-0021](0021-montee-php-8-6-reportee.md)
- **Contexte projet** : sylius-b2b-demo
- **Story** : [US-313](../../project-management/backlog/user-stories/US-313.md) (sprint 64), PR #283 et #284

## Contexte

L'ADR-0021 reportait la montée vers PHP 8.6 tant que deux verrous restaient fermés : aucune image FrankenPHP pour 8.6, et un paquet verrouillé (`league/oauth2-server`) qui l'excluait. La veille hebdomadaire les a vus levés tous les deux le 2026-12-11 (issue #280). Thibaut a ajouté US-313 au sprint 64 le jour même.

Relevé avant la bascule (T-313-01, détail dans [US-313-tasks.md](../../project-management/sprints/sprint-64-plugins-phpstan-2-4-et-deprecations-demo/tasks/US-313-tasks.md)) :

- l'image `dunglas/frankenphp:1-php8.6-bookworm` (index `sha256:2217ec23…`) embarque FrankenPHP 1.14.1 et PHP 8.6.0, compilé en **ZTS**. Le modèle de threads des ADR-0002 et ADR-0013 est donc conservé ;
- `mbstring` n'est plus fournie par l'image ;
- `apcu` ne compile pas en 8.6 ;
- `composer why-not php 8.6.0` ne trouve aucun paquet bloquant.

## Décision

**La démo tourne en PHP 8.6.** Les mêmes versions partout, vérifiées par `tests/Unit/Docker/PhpVersionTest.php` :

- l'image `dunglas/frankenphp:1-php8.6-bookworm`, épinglée par digest (`bin/check-pinned-refs`, US-081) ;
- `mbstring` installée et `apcu` retirée, car ni la démo ni le lock ne l'exigent ;
- `php-version: "8.6"` dans les cinq jobs de la CI et dans la veille hebdomadaire ;
- `config.platform.php` à `8.6.0` : le lock ne change que son `content-hash`, sans mise à jour de paquet.

La contrainte racine reste `php: ^8.5`. Il n'existe pas d'image `ghcr.io/sylius/sylius-php:8.6-alpine` pour les tests locaux sous Docker ([tests-locaux.md](../tests-locaux.md)), et tous les paquets verrouillés acceptent les deux versions.

**La veille suit la version suivante, PHP 8.7** : c'est la version que déclarait la branche principale de php-src le 2026-12-11 (`8.7.0-dev`). `PhpUpgradeWatchSection` vérifie chaque semaine les deux mêmes verrous pour la cible `8.7.0` (tag d'image `php8.7`). Quand les deux sont levés, le rapport demande de rouvrir cette ADR.

## Ce que la bascule a montré

- **CI** : la suite complète passe sous PHP 8.6 dès la bascule seule, sans aucune correction de code (run 48758119970 sur la PR, 48759451589 sur `main`). T-313-03 n'a rien eu à corriger.
- **Sessions** : PHP 8.6 change trois défauts (`use_strict_mode`, `cookie_httponly`, `cookie_samesite="Lax"`). Symfony les fixe lui-même : `framework.session` donne `cookie_samesite: lax` et `cookie_httponly: true`, relevés en production. Le cookie de session était donc déjà `SameSite=Lax` en 8.5, et le parcours PunchOut garde le même comportement. Les tests de smoke du simulateur PunchOut passent en 8.6 : ouverture de session, retour du panier, demande de commande.
- **XML** : les 117 tests unitaires du plugin Factur-X passent sous PHP 8.6.0, y compris la validation contre le XSD Factur-X EN 16931 et les règles métier. Le test de smoke de la démo télécharge une facture Factur-X (PDF avec `factur-x.xml`).
- **Intl** : `NumberFormatter('fr_FR')` écrit `35,76 €` dans l'image. Les tests de smoke des pages en français passent.
- **Production** (2026-12-11) : `PHP 8.6.0 (ZTS)`, `FrankenPHP v1.14.1`. `tmonier:health:check` donne 22 contrôles OK et 1 avertissement attendu (OPcache inactif en CLI) ; `environment.php_version` annonce un support jusqu'au 2030-12-31.

## Conséquences

### Positives

- La démo montre la dernière version de PHP, sur la même architecture (ADR-0002, ADR-0013) et la même chaîne d'approvisionnement (image officielle épinglée).
- La branche 8.6 est supportée jusqu'au 2030-12-31, contre 2029-12-31 pour la 8.5.
- La question de la version suivante reste posée par le rapport hebdomadaire, et non par une enquête à refaire.

### Négatives

- Les tests locaux sous Docker tournent encore en 8.5 (`sylius-php:8.5-alpine`). C'est la CI qui fait foi pour la version 8.6.
- La matrice PHP des plugins n'inclut pas encore 8.6. Le constat est écrit par T-313-07, hors du périmètre de la démo.

### Retour arrière

Revenir sur #283 suffit : l'image 8.5 épinglée revient, avec `apcu` et la plateforme 8.5.13. Aucune donnée n'a migré.

## Alternatives écartées

- **Contrainte racine `^8.6`** : elle empêcherait de lancer les tests en local dans l'image `sylius-php` 8.5, sans rien apporter à la production, que la plateforme Composer fixe déjà.
- **Viser PHP 9.0 dans la veille** : aucune branche de php-src ne le prépare. La veille suit la version que php-src annonce, et se réoriente quand php-src change.
