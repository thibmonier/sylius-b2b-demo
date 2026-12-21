# EPIC-24 — Sécurité des transactions : comptes clients protégés et commandes à risque signalées à l'ADV

> Exigences : demande de Thibaut du 2026-12-17 · 13 stories · 53 points · deux nouveaux paquets Composer `tmonier/sylius-order-risk-plugin` et `tmonier/sylius-account-security-plugin`, plus des signaux livrés par `company-verification`, `trade-credit` et `facturx` · plugins autonomes d'abord, démo ensuite

## Description

Une boutique B2B perd de l'argent de deux façons qu'aucun outil de paiement ne voit en entier :

- **la prise de contrôle d'un compte client** : un tiers obtient le mot de passe d'un acheteur, ajoute une adresse de livraison et passe une commande parfaitement « payée » (en compte, sur l'encours de l'entreprise) ;
- **la commande illégitime** : montant hors de l'historique de l'entreprise, rafale de commandes, livraison express vers une adresse jamais vue, premier achat d'un compte tout juste créé.

Le prestataire de paiement ne voit que la carte ; en B2B, une bonne part des commandes ne passe même pas par lui (paiement à terme). C'est l'**ADV** (administration des ventes) qui doit voir le risque, **avant l'expédition**, avec la raison écrite en clair.

Deux plugins, parce que les deux besoins ne se déclenchent pas au même moment et qu'une boutique peut vouloir l'un sans l'autre :

**`order-risk`** (US-337 à US-340) : un score de risque par commande, construit à partir de **signaux** ; au-delà d'un seuil, l'expédition est bloquée et la commande entre dans une **file de revue ADV** ; l'ADV valide ou rejette, la décision est tracée.

**`account-security`** (US-341 à US-345, US-350) : protéger le compte client lui-même (connexion depuis un appareil inconnu, changements sensibles, essais de mots de passe, double authentification) et transmettre ces événements à `order-risk` comme signaux.

### Le contrat de signal — même règle d'inversion que les sondes de santé

Un signal rend un **score** et une **raison lisible** (« adresse de livraison jamais utilisée par l'entreprise »). `order-risk` possède l'interface ; tout autre plugin qui fournit un signal (`account-security`, `company-verification`, `trade-credit`) la déclare en `suggest` / `require-dev`, jamais en `require`, et n'enregistre sa classe **que si l'interface existe** — le mécanisme d'[US-303](../user-stories/US-303.md), prouvé par un test qui boote le conteneur sans `order-risk`.

### Bloquer l'expédition, pas le paiement (décision du 2026-12-17)

[`order-hold`](https://github.com/thibmonier/sylius-order-hold-plugin) bloque le **paiement** (annulation des impayés, moyens de paiement, entrée en paiement) ; il ne sait rien de l'expédition. La revue de risque bloque seulement l'**expédition** : un garde sur la transition `ship` du workflow `sylius_shipment`, posé par `order-risk`. Plusieurs gardes Symfony Workflow coexistent sans se remplacer, donc rien à mutualiser dans `order-hold` tant qu'un seul plugin en a besoin (règle de trois).

**Piège à couvrir dans US-338** : une commande exportée vers un ERP (`erp-flatfile`, webhook de commande) peut partir de l'entrepôt sans repasser par Sylius. La commande en revue doit être visible comme telle dans ce qui sort de Sylius, ou ne pas en sortir.

## MMF (Minimum Marketable Feature)

**Plus petite version livrable** : US-336, US-337, US-338, US-339 (order-risk v0.1) puis US-341, US-342, US-343 (account-security v0.1). L'ADV voit les commandes à risque avant l'expédition, avec leurs raisons, et décide ; le client est prévenu d'une connexion inhabituelle et d'un changement sensible sur son compte, et les essais de mots de passe sont freinés.
**Valeur** : passer de « on découvre la fraude à la réclamation du vrai client » à « l'ADV a bloqué le colis, avec la raison sous les yeux ».
**US incluses** : US-336 à US-347 et US-350 (Must : 33 points, Should : 16 points, Could : 4 points ; redécoupage du 2026-12-21).

## Règles transverses

- Definition of Done de chaque nouveau plugin : dépôt durci comme [US-209](../user-stories/US-209.md) ; CI Sylius 2.2/2.3 ; README en anglais et en français ; Packagist soumis par Thibaut, aucun tag sans GO ; ton neutre (politique Sylius Plus : aucune comparaison ; le spike US-336 vérifie l'absence de recoupement avec Sylius Plus).
- **Plugins autonomes d'abord** (décision du 2026-12-17) : chaque story se prouve dans l'application de test du plugin ; l'intégration dans la démo (fixtures avec une commande à risque, parcours guidé) fera l'objet d'une story à part, après les v0.1.
- **Aucune décision automatique** (RGPD, article 22) : le score signale, l'ADV décide. Aucun rejet ni annulation sans action humaine.
- **Données personnelles** : adresse IP, appareil et historique de connexion sont des données personnelles. Base légale : intérêt légitime de prévention de la fraude (considérant 47) ; durée de conservation configurable, bornée par défaut ; purge par commande planifiée ; texte d'information proposé dans le README. Jamais de mot de passe, de code ni de jeton dans un journal.
- **Aucun prestataire de paiement** pour l'instant (décision du 2026-12-17) : pas d'adaptateur Stripe Radar, Adyen ou autre ; le contrat de signal le permettra plus tard.
- Les signaux sont **bornés en coût** : requêtes agrégées, jamais de chargement de l'historique complet d'une entreprise ; un signal qui échoue rend « non mesurable » et n'empêche ni la commande ni le score des autres.

## Stories

> Les fiches US sont rédigées au cadrage de leur sprint. Fiche d'[US-336](../user-stories/US-336.md) écrite à la planification du sprint 67 (2026-12-20) ; fiches d'[US-337](../user-stories/US-337.md), d'[US-341](../user-stories/US-341.md) et d'[US-350](../user-stories/US-350.md) écrites le 2026-12-21 après le [spike](../../analysis/2026-12-21-spike-securite-transactions.md), qui a redécoupé US-341, US-343, US-344 et US-345.

| Story | Titre | MoSCoW | Points | Plugin |
|---|---|---|---|---|
| US-336 | Spike sécurité des transactions : ce que Symfony, Sylius, Sylius Plus et l'écosystème fournissent déjà ; géolocalisation IP ; RGPD et cookies d'appareil | Must | 3 | — |
| US-337 | order-risk : squelette, contrat de signal facultatif, score par commande et seuil configurable | Must | 5 | order-risk |
| US-338 | order-risk : file de revue ADV — expédition bloquée par un garde de workflow, grille « Commandes à vérifier » avec les raisons, décision valider / rejeter tracée ; commandes en revue ou rejetées retenues des exports tant qu'elles ne sont ni validées ni annulées | Must | 5 | order-risk |
| US-339 | order-risk : signaux de commande (lot 1) — adresse de livraison nouvelle, première commande d'un compte, montant hors de l'historique de l'entreprise, rafale de commandes, livraison express vers une adresse nouvelle | Must | 5 | order-risk |
| US-340 | order-risk : alertes ADV — courriel à la mise en revue, encart du tableau de bord admin, webhook facultatif (`webhook-outbox`), sonde de santé « commandes en revue depuis plus de N heures » | Should | 3 | order-risk |
| US-341 | account-security : squelette, connexion depuis un appareil ou un pays inconnu (base MMDB fournie par l'intégrateur, cookie d'appareil signé), courriel au client, appareils connus dans le compte client | Must | 5 | account-security |
| US-350 | account-security : « ce n'était pas moi » — sessions révoquées sans changement de mot de passe, signal transmis à order-risk | Must | 3 | account-security |
| US-342 | account-security : changements sensibles (courriel, mot de passe, adresse ajoutée, acheteur ajouté à l'entreprise) notifiés au client ; délai de refroidissement transmis comme signal à order-risk | Must | 5 | account-security |
| US-343 | account-security : essais de mots de passe freinés par compte et par adresse IP, sans permettre de bloquer le compte d'un autre — `login_throttling` de Symfony réglé et prouvé, pare-feux `api_*` couverts | Must | 2 | account-security |
| US-344 | account-security : double authentification (TOTP ou code par courriel) par `scheb/2fa-bundle`, facultative pour le client, exigible par une entreprise pour ses acheteurs (`company-accounts` facultatif) | Should | 8 | account-security |
| US-345 | account-security : mot de passe compromis refusé à la création et au changement — contrainte `NotCompromisedPassword` de Symfony (k-anonymat) posée sur les formulaires Sylius | Could | 1 | account-security |
| US-346 | Signaux B2B fournis par les plugins : SIREN cessé ou TVA invalide (`company-verification`), encours presque épuisé (`trade-credit`), circuit d'approbation contourné (`purchase-approval`) | Should | 5 | 3 plugins |
| US-347 | Fraude au changement de RIB : coordonnées bancaires vérifiées affichées dans le compte client et sur les factures Factur-X | Could | 3 | facturx |

## Dépendances

```mermaid
graph LR
    US336[US-336 spike] --> US337[US-337 squelette order-risk]
    US336 --> US341[US-341 squelette account-security]
    US337 --> US338[US-338 file de revue ADV]
    US337 --> US339[US-339 signaux de commande]
    US338 --> US340[US-340 alertes ADV]
    US341 --> US342[US-342 changements sensibles]
    US341 --> US343[US-343 essais de mots de passe]
    US341 --> US344[US-344 double authentification]
    US341 --> US345[US-345 mots de passe compromis]
    US341 --> US350[US-350 ce n'était pas moi]
    US337 --> US350
    US337 --> US342
    US337 --> US346[US-346 signaux B2B des plugins]
    US338 --> US347[US-347 RIB vérifié]
```

**Notes** : US-336 précède tout ; ses réponses (géolocalisation, cookies, recoupement Sylius Plus) peuvent redécouper US-341 et US-344. Les deux plugins avancent en parallèle après leur squelette. US-342 dépend d'US-337 seulement pour transmettre son signal ; la notification au client se livre sans `order-risk`. US-347 est indépendante techniquement, rangée après US-338 par ordre de valeur.

## Décisions de cadrage (2026-12-17)

1. Aucun prestataire de paiement visé pour l'instant.
2. Double authentification facultative pour le client ; une entreprise peut l'exiger de ses acheteurs.
3. Une commande en revue bloque l'expédition seulement, pas le paiement.
4. Plugins autonomes d'abord ; la démo vient après.

## Questions tranchées par Thibaut le 2026-12-21 (après le spike US-336)

Détail et sources : [rapport du spike](../../analysis/2026-12-21-spike-securite-transactions.md).

1. **Géolocalisation IP** : le plugin lit un fichier MMDB dont l'intégrateur donne le chemin (GeoLite2, DB-IP Lite…) ; il n'embarque aucune donnée et n'appelle aucun service. Sans fichier, seul le signal « pays inconnu » est éteint.
2. **Appareil connu** : cookie à identifiant aléatoire signé, 90 jours glissants (plafond 13 mois), pas d'empreinte d'appareil. Rangement dans l'exemption CNIL « sécurité de l'authentification » : interprétation signalée dans le README, à valider par le DPO de l'intégrateur.
3. **Rejet par l'ADV** : le rejet marque la commande et l'expédition reste bloquée ; l'ADV annule ensuite par l'action Sylius habituelle. `order-risk` ne change jamais l'état de la commande.
4. **Seuil et poids** : configuration (développeur) en v0.1 ; réglage dans l'administration seulement si une boutique le demande.
5. **Exports** : une commande en revue est retenue par `erp-flatfile` jusqu'à la décision, via une interface facultative fournie par `order-risk`. Une commande rejetée reste retenue tant que l'ADV ne l'a pas annulée : l'interface rend `pending_review`, `approved` ou `rejected`, et seules les commandes `approved` ou jamais mises en revue sont exportées (précision du 2026-12-21, à confirmer par Thibaut dans la revue de la PR).
6. **Redécoupage d'account-security** : US-343 réduite à 2 points, US-345 à 1 point, US-344 sur `scheb/2fa-bundle`, US-341 scindée avec la nouvelle US-350.
