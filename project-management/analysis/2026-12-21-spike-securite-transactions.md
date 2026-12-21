# Spike US-336 — Sécurité des transactions : l'existant, la géolocalisation, l'appareil connu

> Date : 2026-12-21 · Story : [US-336](../backlog/user-stories/US-336.md) · Epic : [EPIC-24](../backlog/epics/EPIC-24.md) · Sprint : [67](../sprints/sprint-67-spike-securite-veille-et-marketplace/sprint-goal.md)
> Toutes les sources web ont été consultées le **2026-12-21**. Les lectures de code portent sur la démo installée (Sylius **v2.3.5**, Symfony **8.2.2**), en lecture seule. Chemins de code relatifs à la racine de la démo.
> Toute affirmation qu'aucune source ne confirme est marquée **« non vérifiée »** et n'oriente aucune décision. Les pages web ont été lues par un outil de résumé : les citations sont à relire sur la page avant toute reprise dans un texte public.

## Conclusion

**`order-risk` reste à écrire en entier ; `account-security` se réduit à de l'assemblage.**

- **order-risk (US-337 à US-340)** : rien de comparable dans Symfony, Sylius ni l'écosystème libre. Le seul plugin Sylius de fraude trouvé envoie chaque commande à un service externe, ce que l'epic écarte. Le point d'ancrage d'US-338 est confirmé : `sylius_shipment` est un **Symfony Workflow** (type `state_machine`), la transition `ship` va de `ready` à `shipped`, et l'action admin passe par `Workflow::can/apply`. Un garde sur `workflow.sylius_shipment.guard.ship` bloque donc l'expédition.
- **account-security (US-341 à US-345)** : Symfony fournit déjà le freinage des connexions sans verrouillage du compte (US-343) et le contrôle des mots de passe compromis par k-anonymat (US-345). `scheb/2fa-bundle` fournit la double authentification (US-344). Ce qui reste à écrire : la détection d'appareil ou de pays inconnu, les courriels au client, le lien « ce n'était pas moi » et la **révocation des sessions**, absente de Symfony.
- **Géolocalisation** : le plugin ne livre aucune base. Il lit un fichier MMDB fourni par l'intégrateur ; sans fichier, seul le signal « pays inconnu » est éteint.
- **Appareil connu** : cookie à identifiant aléatoire signé, pas d'empreinte d'appareil.

Redécoupage proposé : voir « Conséquences pour les stories ». Les décisions de Thibaut sont consignées en fin de rapport.

## 1. Symfony 8.2

| Fonction | Classement | Ce qui est fourni | Source |
|---|---|---|---|
| `login_throttling` | fournie | Deux limiteurs : identifiant normalisé + IP (`max_attempts`, 5 par défaut) et IP seule (5 × `max_attempts`), fenêtre d'une minute. Pas de verrouillage du compte : un tiers depuis une autre IP ne bloque pas le vrai client. Limite identifiant + IP remise à zéro à la connexion réussie. | `vendor/symfony/security-http/RateLimiter/DefaultLoginRateLimiter.php:22-32,52-106` ; `vendor/symfony/security-bundle/DependencyInjection/Security/Factory/LoginThrottlingFactory.php:56-82` ; [doc Symfony](https://symfony.com/doc/current/security.html) |
| Réglage dans la démo | fournie | Pare-feux `admin` et `shop` à `max_attempts: 10`. Les pare-feux `api_*` (JWT) n'en ont pas. | `config/packages/security.yaml:35,100` |
| Composant RateLimiter | fournie | Fenêtres fixes, glissantes, seau à jetons ; réutilisable pour freiner autre chose que la connexion (envoi de courriels d'alerte). | `vendor/symfony/rate-limiter/` |
| `NotCompromisedPassword` | fournie | SHA-1 du mot de passe, seuls les **5 premiers caractères** partent vers `api.pwnedpasswords.com`, comparaison du reste en local. Options `threshold` et `skipOnError` (faux par défaut : une panne de l'API lève une exception). | `vendor/symfony/validator/Constraints/NotCompromisedPasswordValidator.php:33,78-99` ; [doc](https://symfony.com/doc/current/reference/constraints/NotCompromisedPassword.html) |
| Événements de sécurité | fournie | `LoginSuccessEvent`, `LoginFailureEvent`, `LogoutEvent`, `InteractiveLoginEvent`, `CheckPassportEvent`, etc. Aucun ne porte d'appareil ni de pays. | `vendor/symfony/security-http/Event/` |
| Cookie « se souvenir de moi » signé | fournie | HMAC de l'identifiant, de l'expiration et des `signature_properties` (par défaut le mot de passe haché). Rotation de secret depuis 8.2. | `vendor/symfony/security-core/Signature/SignatureHasher.php:32-40` ; [doc](https://symfony.com/doc/current/security/remember_me.html) |
| Révoquer les sessions d'un utilisateur | **absente** | Seul mécanisme : un changement de mot de passe dé-authentifie les sessions et invalide les cookies « se souvenir de moi ». Sans changement de mot de passe, il faut une propriété de type `forceReloginAt` (via `signature_properties` et `EquatableInterface`), patron documenté par Symfony. | `vendor/symfony/security-http/Firewall/ContextListener.php:324-329` ; [doc remember-me](https://symfony.com/doc/current/security/remember_me.html) |
| Double authentification | **absente** | Rien dans Symfony ; `login_link` (connexion sans mot de passe) ne couvre pas le besoin. | [doc login_link](https://symfony.com/doc/current/security/login_link.html) |

## 2. Sylius 2.3.5

| Fonction | Classement | Ce qui est fourni | Source |
|---|---|---|---|
| Workflow `sylius_shipment` | fournie | Symfony Workflow `state_machine` : places `cart`, `ready`, `shipped`, `cancelled` ; transitions `create`, `ship` (`ready` → `shipped`), `cancel`. winzou n'est pas installé (un fichier winzou résiduel existe dans `ShippingBundle`, sans effet). | `vendor/sylius/sylius/src/Sylius/Bundle/CoreBundle/Resources/config/app/workflow/sylius_shipment.yaml:1-25` (relu le 2026-12-21) |
| Garde sur `ship` | fournie | Événement `workflow.sylius_shipment.guard.ship` (convention Symfony Workflow, classe `GuardEvent`). Sylius écoute déjà `transition.ship` et `completed.ship`. Le nom exact de l'événement de garde n'a pas été prouvé par un test : **à prouver en premier dans US-338**. | `vendor/symfony/workflow/Event/GuardEvent.php` ; `vendor/sylius/sylius/src/Sylius/Bundle/CoreBundle/Resources/config/services/listeners/workflow/shipment.php:23-31` |
| Action admin « Expédier » | fournie | `PUT /shipments/{id}/ship` → contrôleur ressource avec `state_machine: {graph: sylius_shipment, transition: ship}` ; `Workflow::can` faux = transition non appliquée. L'API admin passe aussi par la machine à états. | `vendor/sylius/sylius/src/Sylius/Bundle/AdminBundle/Resources/config/routing/shipment.yml:21-34` ; `vendor/sylius/resource-bundle/src/Bundle/Controller/Workflow.php:38-60` |
| Expédition au niveau commande | fournie | `sylius_order_shipping` passe à `shipped` quand tous les envois le sont (`OrderShippingStateResolver`). Le garde se pose donc sur le **shipment**, pas sur la commande. | `vendor/sylius/sylius/src/Sylius/Component/Core/StateResolver/OrderShippingStateResolver.php:41` |
| Changement de mot de passe | fournie | `sylius.user.pre_password_change` / `post_password_change` ; réinitialisation : `pre/post_password_reset`. | `vendor/sylius/sylius/src/Sylius/Bundle/UserBundle/UserEvents.php:26-32` |
| Changement de courriel | fournie (partielle) | Pas d'événement dédié : `sylius.customer.pre_update` / `post_update`. Sylius efface déjà la vérification si le courriel change. Lecture de l'ancien courriel dans `pre_update` : **non vérifiée**. | `vendor/sylius/sylius/src/Sylius/Bundle/ShopBundle/EventListener/CustomerEmailUpdaterListener.php:43-98` |
| Adresse ajoutée | fournie | `sylius.address.pre_create` / `post_create` (convention du ResourceBundle). | `vendor/sylius/sylius/src/Sylius/Bundle/ShopBundle/Resources/config/routing/account/address_book.yml:18-35` |
| Historique de connexion | **absente** | Seule la date `lastLogin` est tenue ; aucune IP, aucun appareil. | `vendor/sylius/sylius/src/Sylius/Bundle/UserBundle/EventListener/UserLastLoginSubscriber.php:36-44` |
| IP de la commande | fournie | `OrderCustomerIpListener` enregistre l'IP du client sur la commande : réutilisable par un signal. | `vendor/sylius/sylius/src/Sylius/Bundle/ShopBundle/EventListener/OrderCustomerIpListener.php` |
| Pare-feu boutique | fournie | `form_login` et `json_login`, `login_throttling`, `remember_me` (1 an), `logout` avec `invalidate_session: false` (le panier survit). Ce dernier point compte pour la révocation : une déconnexion ne détruit pas la session. | `config/packages/security.yaml:84-116` |
| Score ou revue de risque | **absente** | Rien dans le noyau. | recherche `fraud|risk` dans `vendor/sylius/sylius/src` |
| Courriel sur changement sensible | **absente** | Le noyau n'envoie que confirmation de compte, vérification, réinitialisation, confirmation de commande et d'expédition. | `vendor/sylius/sylius/src/Sylius/Bundle/CoreBundle/Resources/config/services/mailer.php` |

## 3. Recoupement Sylius Plus

- La page publique [sylius.com/plus](https://sylius.com/plus/) liste les modules (B2B Suite, Marketplace Suite, Multi-store, RMA, Multi-source Inventory, Loyalty, RBAC, Partial Shipment, RFQ, Product Configurator, Subscription). Aucune mention de fraude, de score de risque, de revue de commande avant expédition, de double authentification ni d'alerte d'appareil.
- La documentation `docs.sylius.com/sylius-plus` redirige vers une **authentification** : son contenu n'a pas pu être lu. L'absence de recoupement y est donc **non vérifiée**, comme au spike US-286.
- Point de vigilance pour US-338 : la permission « valider une commande à risque » reste une permission Sylius standard de route, sans gestion de rôles propre.
- Politique inchangée : aucun recoupement confirmé ; aucune comparaison n'est reprise dans les textes publics.

## 4. Écosystème

| Paquet | Ce qu'il fournit | État | Source |
|---|---|---|---|
| `scheb/2fa-bundle` | TOTP, code par courriel, appareils de confiance, codes de secours (paquets séparés), licence MIT | v8.11.0 du 2026-12-20, Symfony `^7.4 \|\| ^8.0`, PHP jusqu'à 8.6. Intégration au pare-feu `shop` et à `ShopUser` : **non vérifiée** | [Packagist](https://repo.packagist.org/p2/scheb/2fa-bundle.json), [GitHub](https://github.com/scheb/2fa) |
| `spiriitlabs/auth-log-bundle` | Détecte nouvelle IP, lieu ou navigateur, envoie un courriel, émet `NEW_DEVICE` ; `geoip2/geoip2` suggéré | v4.0.3 du 2026-12-07, Symfony `^8.0` accepté. Intégration Sylius : **non vérifiée** | [Packagist](https://packagist.org/packages/spiriitlabs/auth-log-bundle) |
| `3brs/sylius-enterprise-security-plugin` | Annonce TOTP, appareils de confiance, politique de mots de passe, liste des sessions avec révocation, alerte nouvel appareil, historique de connexions | v1.2.0 du 2026-10-13, `sylius/sylius ^2.1`, MIT. Projet jeune (v1.0.0 le 2026-09-18). Qualité et compatibilité Symfony 8.2 : **non vérifiées** | [Packagist](https://packagist.org/packages/3brs/sylius-enterprise-security-plugin) |
| `fraudlabspro/sylius-fraudlabspro-plugin` | Envoie chaque commande à l'API FraudLabs Pro (clé payante) | v1.0.0 du 2026-06-23, Sylius `^2.0`. Service externe : hors cadre (décision du 2026-12-17) | [Packagist](https://packagist.org/packages/fraudlabspro/sylius-fraudlabspro-plugin) |

## 5. Question 1 — Géolocalisation IP

| Critère | MaxMind GeoLite2 Country | DB-IP Lite Country | IPinfo Lite | Service externe (API) | Reporter le signal |
|---|---|---|---|---|---|
| Licence | EULA GeoLite : usage interne, attribution, anciennes versions détruites sous 30 jours | CC BY 4.0 | CC BY-SA 4.0 | CGU du service | — |
| Coût | gratuit ; une licence GeoLite commerciale est proposée pour l'incorporer dans un produit (prix **non vérifié**) | gratuit | gratuit | ipinfo Lite : 0 $, pays seulement ; ipapi.co : 100 requêtes par jour gratuites « pas pour la production », puis à partir de 15 $ par mois pour 60 000 requêtes | 0 |
| Compte | compte et clé de licence obligatoires | aucun annoncé (**non vérifiée**) | **non vérifiée** | clé d'API | — |
| Mise à jour | mardi et vendredi, `geoipupdate` | mensuelle | quotidienne | en direct | — |
| Ce qui sort de la boutique | rien à la requête | rien | rien | **l'IP de chaque connexion** | rien |
| Lecteur PHP | `maxmind-db/reader` v1.15.0, Apache-2.0 | même format MMDB | MMDB proposé | client HTTP | — |

Sources : [EULA GeoLite](https://www.maxmind.com/en/geolite2/eula), [GeoLite gratuit et commercial](https://www.maxmind.com/en/geolite-free-ip-geolocation-data), [tarifs ipinfo](https://ipinfo.io/pricing), [tarifs ipapi](https://ipapi.co/pricing/), [GeoLite2](https://dev.maxmind.com/geoip/geolite2-free-geolocation-data/), [mises à jour](https://dev.maxmind.com/geoip/updating-databases/), [DB-IP Lite](https://db-ip.com/db/download/ip-to-country-lite), [IPinfo Lite](https://ipinfo.io/lite), [maxmind-db/reader](https://packagist.org/packages/maxmind-db/reader).

- Un paquet Packagist ne peut pas embarquer GeoLite2 : usage interne, divulgation encadrée, destruction des anciennes versions. C'est une déduction de l'EULA, pas une phrase de MaxMind.
- Un service externe transfère l'IP de chaque connexion à un sous-traitant (contrat de sous-traitance, registre, information, transfert hors UE possible) et ajoute une dépendance réseau à la connexion.
- Support de PHP 8.6 par `maxmind-db/reader` : la contrainte `>=7.2` n'a pas de plafond, mais la CI amont n'a pas été lue (**non vérifiée**).

**Proposition** : interface `CountryResolverInterface` dans `account-security`, implémentation par défaut qui lit un fichier MMDB dont l'intégrateur donne le chemin (`maxmind-db/reader` en `suggest`). Le plugin ne livre aucune donnée et n'appelle aucun service. Sans fichier, le signal « pays inconnu » est éteint et le reste fonctionne. Le README renvoie vers `geoipupdate` et laisse licence et attribution à l'intégrateur. La santé signale une base de plus de N jours.

## 6. Question 2 — Appareil connu

| Critère | Cookie à identifiant aléatoire signé | Empreinte d'appareil |
|---|---|---|
| Article 5(3) ePrivacy | oui (écriture dans le terminal) | oui (avis WP29 9/2014, lignes directrices EDPB 2/2023 §2, §61-63) |
| Exemption de consentement | défendable si la seule finalité est la sécurité de l'authentification | aucune position CNIL ni EDPB lue ne l'admet |
| Maîtrise par la personne | visible, effaçable | invisible, non effaçable |
| Fiabilité | perdu si les cookies sont effacés (fausse alerte « inconnu ») | instable, collisions |
| Précédent | `trusted_device` de scheb (JWT signé, 60 jours par défaut, versionné par utilisateur) ; remember-me de Symfony | aucun dans l'écosystème lu |

Position de la CNIL :
- Sont exemptés « les traceurs destinés à l'authentification auprès d'un service », « y compris ceux visant à assurer la sécurité du mécanisme d'authentification », par exemple « en limitant les tentatives d'accès robotisées ou inattendues » — [Cookies et traceurs : que dit la loi ?](https://www.cnil.fr/fr/cookies-traceurs-que-dit-la-loi).
- Mais « les traceurs utilisés à des fins de lutte contre la fraude, de manière générale, n'entrent pas dans les exemptions », sauf « certaines hypothèses particulières » — [FAQ CNIL, question 16](https://www.cnil.fr/fr/cookies-et-autres-traceurs/regles/cookies/FAQ).
- Lignes directrices : [délibération n° 2020-091 du 17 septembre 2020](https://www.legifrance.gouv.fr/cnil/id/CNILTEXT000042398005).
- La CNIL ne nomme pas la « détection de connexion inhabituelle ». Ranger ce cookie dans l'exemption est une **interprétation**, à faire valider par le DPO de chaque intégrateur. Un questions-réponses de la CNIL du 29 avril 2026 sur la prévention de la fraude n'a pas pu être lu (**non vérifiée**).
- L'exemption tombe si l'identifiant sert à autre chose (statistiques, marketing, score de commande hors sécurité du compte).

**Proposition** : cookie à identifiant aléatoire (≥ 128 bits), signé HMAC avec un secret dérivé, `HttpOnly`, `Secure`, `SameSite=Lax` ; le serveur ne garde que le haché de l'identifiant, lié au client, avec sa date de dernière utilisation. Finalité unique : alerter d'une connexion inhabituelle. Durée par défaut : 90 jours glissants, plafond 13 mois ; historique de connexions purgé à 12 mois. Ces durées sont des choix de conception, aucune source ne les impose. Pas d'empreinte d'appareil.

## 7. Questions 3 à 5 (conception, sans recherche externe)

- **Question 3 — rejet par l'ADV.** Proposition : le rejet **marque** la commande et laisse le garde bloquer l'expédition ; l'ADV annule ensuite par l'action Sylius habituelle. `order-risk` ne change jamais l'état de la commande : aucune décision automatique (RGPD, article 22) et un seul chemin d'annulation (stock, remboursement, courriel restent ceux de Sylius).
- **Question 4 — seuils et poids.** Proposition : configuration (développeur) en v0.1 ; réglage dans l'administration reporté à une story à part si une boutique le demande (YAGNI).
- **Question 5 — exports.** Proposition : une commande en revue est **retenue** jusqu'à la décision ; une commande **rejetée reste retenue** tant que l'ADV ne l'a pas annulée (le rejet ne l'annule pas, question 3). `erp-flatfile` interroge un `ReviewStatusInterface` facultatif fourni par `order-risk` (même mécanisme d'inversion que le contrat de signal) et saute les commandes dont le statut est `pending_review` ou `rejected` ; seules les commandes `approved` ou jamais mises en revue partent. Une commande rejetée puis annulée n'est plus exportée, comme toute commande annulée. Exporter avec un statut « en revue » suppose que chaque ERP le respecte : rien ne le garantit.

## Conséquences pour les stories

| Story | Proposition | Points |
|---|---|---|
| US-337, US-339, US-340, US-346, US-347 | Inchangées. US-339 réutilise l'IP de commande déjà stockée par Sylius. | 5, 5, 3, 5, 3 |
| US-338 | Inchangée, précisée : garde sur `workflow.sylius_shipment.guard.ship`, premier test = l'action admin `PUT /shipments/{id}/ship` refusée ; exports retenus selon la question 5. | 5 |
| US-341 | Redécoupée : connexion depuis un appareil ou un pays inconnu, courriel au client, appareils connus dans le compte. Commence par une évaluation bornée (1 h) de `spiriitlabs/auth-log-bundle` ; code maison si l'intégration à `ShopUser` coûte plus que la détection. | 5 |
| US-350 (nouvelle) « ce n'était pas moi » | Sortie d'US-341 : lien du courriel, révocation des sessions (`forceReloginAt` en `signature_properties`, à cause de `invalidate_session: false`), signal transmis à `order-risk`. | 3 |
| US-342 | Inchangée ; réutilise `post_password_change`, `customer.pre/post_update`, `address.post_create`. | 5 |
| US-343 | Réduite : `login_throttling` existe. Reste : réglage documenté, pare-feux `api_*`, test qui prouve qu'une autre IP ne bloque pas le compte. | 3 → 2 |
| US-344 | Réécrite sur `scheb/2fa-bundle` : le travail devient l'intégration Sylius (pare-feu `shop`, `ShopUser`, écrans du compte, exigence par entreprise). Taille inchangée, le risque est dans l'intégration. | 8 |
| US-345 | Réduite à la configuration de `NotCompromisedPassword` sur inscription, changement et réinitialisation, avec `skipOnError` décidé. | 3 → 1 |

Total de l'epic : 53 points, inchangé (US-343 −1, US-345 −2, US-350 +3).

## Points non vérifiés

- Nom exact de l'événement de garde (à prouver par le premier test d'US-338).
- Lecture de l'ancien courriel dans `sylius.customer.pre_update`.
- Intégration de `scheb/2fa-bundle` et de `spiriitlabs/auth-log-bundle` avec `ShopUser` et le pare-feu `shop`.
- Contenu de la documentation Sylius Plus (derrière authentification).
- Questions-réponses CNIL du 29 avril 2026 sur la prévention de la fraude.
- Support de PHP 8.6 par `maxmind-db/reader` ; compte requis pour DB-IP Lite et IPinfo Lite.
- Qualité et maturité de `3brs/sylius-enterprise-security-plugin`.

## Décisions de Thibaut

Le 2026-12-21, Thibaut a retenu toutes les propositions du rapport :

1. **Géolocalisation** : fichier MMDB fourni par l'intégrateur, aucune donnée livrée, aucun service appelé.
2. **Appareil connu** : cookie à identifiant aléatoire signé, 90 jours glissants, pas d'empreinte.
3. **Rejet** : la commande est marquée, l'annulation reste l'action Sylius habituelle.
4. **Seuil et poids** : configuration en v0.1.
5. **Exports** : commande en revue retenue par `erp-flatfile`.
6. **Redécoupage** : comme proposé ; nouvelle story [US-350](../backlog/user-stories/US-350.md). Fiches [US-337](../backlog/user-stories/US-337.md) et [US-341](../backlog/user-stories/US-341.md) écrites pour le sprint 68.
