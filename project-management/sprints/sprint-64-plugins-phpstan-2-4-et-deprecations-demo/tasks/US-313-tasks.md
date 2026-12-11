# US-313 — Montée de la démo vers PHP 8.6 sur FrankenPHP 1.14 : tâches

> Story : [US-313](../../../backlog/user-stories/US-313.md) · 5 points · Should · Dépôt : `sylius-b2b-demo` · Ajoutée au sprint 64 le 2026-12-11 (choix de Thibaut, 16 points sur 15)

Origine : l'issue de veille #280 (2026-12-11) dit « Les deux verrous sont levés ». Relevé du jour : `dunglas/frankenphp:1-php8.6-bookworm` existe en PHP 8.6.0 (index multi-architecture, amd64 compris, digest `sha256:2217ec236f2b5c2f03a1b3bef667e22667825adcf695a731b46f919769c2f1ba`) ; `league/oauth2-server` est déjà en 9.5.0 dans le lock. Le digest relevé par le spike le 2026-11-22 est périmé : on épingle celui du jour de la PR.

| ID | Type | Contenu | Heures | Dépend de | Statut |
|----|------|---------|--------|-----------|--------|
| T-313-01 | [OPS] | Relevé avant code, consigné ici : digest de l'image 8.6 du jour ; ZTS mesuré dans l'image ; extensions requises (`mbstring` à ajouter, `apcu` à retirer, `exif`, `intl`, `wkhtmltox`) ; `composer why-not php 8.6.0` sur le lock ; image construite en local en amd64. Une extension ou un paquet qui bloque : arrêt et question à Thibaut (scénario d'erreur de la story) | 1 h | — | ✅ Done |
| T-313-02 | [OPS] | Bascule seule, poussée d'abord pour voir le rouge en CI (règles 26 et 39) : `docker/Dockerfile` épinglé sur l'image 8.6 par digest (`bin/check-pinned-refs`), `mbstring` ajoutée, `apcu` retirée ; `config.platform.php` en 8.6.0 ; `php-version: "8.6"` dans `ci.yaml` et `stack-versions-weekly.yml` ; lock écrit avec Composer 2.10.3 | 2 h | T-313-01 | ✅ Done |
| T-313-03 | [BE] | Corrections de compatibilité vues en CI (sessions `SameSite=Lax`, DOM et sérialisation XML de cXML et Factur-X, `TypeError` d'Intl) ; une ligne de test par cas (règle 33) ; PHPStan bas et haut Symfony, ECS et Rector en local (règles 31, 43 et 44) ; `proof.json` rafraîchi sur l'hôte si un fichier de test est ajouté (règle 34) | 3 h | T-313-02 | ✅ Done |
| T-313-04 | [TEST] | Essais consignés ici : session PunchOut cXML jusqu'au retour cross-site avec le panier ; document Factur-X généré sous 8.6 et validé ; pages localisées (prix et dates en français) | 1,5 h | T-313-03 | ✅ Done |
| T-313-05 | [DOC] | ADR-0022 qui remplace l'ADR-0021 (statut « Remplacée ») et index des ADR ; `PhpUpgradeWatchSection` (US-239) pointée sur la cible suivante, une ligne de test par cas, rouge vu en CI | 1,5 h | T-313-02 | 👀 Review |
| T-313-06 | [OPS] | Après la fusion et le déploiement par Thibaut : CI de `main` suivie (règle 32) ; deux modes de l'ADR-0013 remesurés en trois passes, écart consigné ; relevé `tmonier:health:check` (règle 37) ; retour arrière prêt (image 8.5 épinglée, sans migration de données) | 1,5 h | T-313-04, T-313-05 | ✅ Done |
| T-313-07 | [DOC] | Matrice PHP 8.6 des plugins : constat écrit (contraintes `php`, matrices de CI) et story proposée à Thibaut si nécessaire, hors périmètre de la démo | 1 h | T-313-01 | 👀 Review |

**Total** : 11,5 h.

## Relevé T-313-01 (2026-12-11)

Aucun blocage : la bascule peut commencer.

| Point | Mesure |
|-------|--------|
| Image | `dunglas/frankenphp:1-php8.6-bookworm` = `1.14-php8.6-bookworm`, index `sha256:2217ec236f2b5c2f03a1b3bef667e22667825adcf695a731b46f919769c2f1ba` (amd64 `sha256:cffab1a3…`, arm64 `sha256:fb1c33ae…`) ; FrankenPHP v1.14.1, PHP 8.6.0, Caddy v2.11.9 |
| ZTS | `PHP 8.6.0 (cli) (ZTS)`, `Thread Safety => enabled` : modèle de threads des ADR-0002 et ADR-0013 conservé |
| Extensions de l'image | pas de `mbstring` (à installer) ; OPcache intégré |
| Extensions installées | `intl gd zip exif pdo_mysql opcache mbstring bcmath` : toutes chargées ; `apcu` retirée (ni la démo ni le lock ne l'exigent, seulement commentée dans `cache.yaml`) |
| Extensions exigées par le lock | `ctype date dom exif fileinfo filter gd hash iconv intl json libxml mbstring openssl phar simplexml sodium tokenizer xml xmlwriter zip zlib` : toutes présentes |
| Paquets | `composer why-not php 8.6.0` : aucun paquet ; `league/oauth2-server` 9.5.0 accepte `~8.6.0` ; racine `php: ^8.5` inchangée |
| Étage `base` en amd64 | construit en local (émulation, 12 min) ; un 503 passager de téléchargement pendant `install-php-extensions`, repris par l'outil ; `wkhtmltopdf 0.12.6.1 (with patched qt)`, supercronic v0.2.49 |
| Intl | `NumberFormatter` fr_FR : `35,76 €` |
| Rouge de la bascule | run 48756281067 sur c493bde : les 4 lignes de `PhpVersionTest` (image, jobs de CI, veille, plateforme) |
| Sessions | défauts 8.6 mesurés : `session.cookie_samesite=Lax`, `use_strict_mode=On`, `cookie_httponly=On` (à éprouver en T-313-04 sur le retour PunchOut) |

## Bascule et essais (2026-12-11)

- **T-313-02** : #283 (rouge 48756281067 sur les 4 lignes de `PhpVersionTest`, puis bascule seule ad220f2), fusionnée par Thibaut (f888249) ; CI de `main` verte (run 48759451589).
- **T-313-03** : aucune correction nécessaire. La suite complète passe sous 8.6 dès la bascule seule (run 48758119970), sans échec ni nouvelle dépréciation à corriger.
- **T-313-04**, essais :
  - *Sessions et PunchOut* : Symfony fixe lui-même `cookie_samesite: lax` et `cookie_httponly: true` (`debug:config framework session` en production). Le défaut `Lax` de PHP 8.6 ne change donc rien : le cookie était déjà `Lax` en 8.5. Les tests de smoke du simulateur PunchOut (ouverture de session, retour du panier, demande de commande) passent en 8.6.
  - *Factur-X* : les 117 tests unitaires de `sylius-facturx-plugin` passent sous PHP 8.6.0 dans l'image de la démo, y compris la validation contre le XSD EN 16931 et les règles métier ; le test de smoke télécharge une facture Factur-X (`OrderHistorySmokeTest`).
  - *Pages localisées* : `NumberFormatter('fr_FR')` écrit `35,76 €` dans l'image ; les tests de smoke des pages en français passent en CI.
- **T-313-05** : #284 (ADR-0022, ADR-0021 remplacée, veille PHP sur 8.7) ; rouge 48761357043 (5 lignes de `PhpUpgradeWatchSectionTest`).
- **T-313-06**, en production après le déploiement de f888249 : `PHP 8.6.0 (ZTS)`, `FrankenPHP v1.14.1` ; `tmonier:health:check` donne 22 OK et 1 avertissement attendu (`environment.opcache`, SAPI CLI). Mesures de l'ADR-0013 rejouées le jour même : 8.5 et 8.6, classique et worker, trois passes chacun, sur des images construites en local. 8.6 est égale ou plus rapide de 0 à 2 ms au p50, sans écart de mémoire au-delà de la dispersion entre passes ; le tableau est dans l'ADR-0022. Une première série a été écartée : `DEMO_RATE_LIMIT_SHOP` répondait 429, piège ajouté à la méthode de l'ADR-0013. Retour arrière prêt : revenir sur #283.

## Constat T-313-07 : matrice PHP des plugins (2026-12-11)

Relevé sur `origin/main` des 33 dépôts de plugins (`require.php` de `composer.json`, versions `php` des workflows) :

| Constat | Dépôts |
|---------|--------|
| Contrainte `php` qui accepte 8.6 | 33 sur 33 (`^8.2`, ou `^8.3` pour channel-access et registration-approval) |
| CI en 8.2, 8.3 et 8.4 | 21 |
| CI en 8.3 et 8.4 | 12 |
| CI en 8.5 ou 8.6 | **0** |

Les plugins se déclarent donc compatibles avec PHP 8.5 et 8.6, mais leur CI ne l'a jamais vérifié. En PHP 8.6, seule la démo les exerce, et seulement sur ses propres parcours. Pour une suite vitrine, c'est un écart entre ce qui est déclaré et ce qui est prouvé.

**Story créée** (accord de Thibaut du 2026-12-11, hors périmètre d'US-313) : [US-333](../../../backlog/user-stories/US-333.md), « Plugins : PHP 8.6 dans la matrice de CI », au backlog, sprint 65 proposé. Une combinaison haute (Sylius 2.3, Symfony 8, PHP 8.6) par dépôt, en plus de l'existant, avec le rouge vu en CI avant le correctif. Environ 5 points pour 33 dépôts, à mener comme US-331 : en parallèle, au plus 2 workers qui testent en même temps.

## Ordre dans le sprint

Une PR de démo à la fois : #279 (`proof.json`), puis la PR Symfony 8.2.1 et `css-what`, puis T-TECH-64-04, puis US-313 (une seule PR, T-313-02 à T-313-05), puis T-TECH-64-05, qui reste la dernière tâche du sprint et relit le déploiement en 8.6.
