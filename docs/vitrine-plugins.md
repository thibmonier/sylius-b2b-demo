# Vitrine des plugins : classement Sylius Plus et charte de ton (US-063)

Document interne de suivi (sprint 13). Il peut nommer Sylius Plus ; les textes publiés des plugins, eux, suivent la charte de la section 4 et ne le font pas.

- Date de rédaction et de consultation des sources : **2026-10-17**.
- Décision D2 (2026-10-17) : tout est listé, ton neutre, pas de comparaison avec Plus, pas de « alternative gratuite », rien sur les canaux Sylius.
- Règle : aucune fonction de Plus n'est affirmée sans URL ; aucun classement ne s'appuie sur la mémoire.

## 1. Sources relevées (Sylius Plus)

| # | URL | Consultée le | Ce qu'elle apporte | Lisible |
|---|-----|--------------|--------------------|---------|
| S1 | https://sylius.com/plus/ | 2026-10-17 | Les 11 modules de Plus : B2B Suite, Marketplace Suite, Advanced Multi-store, Returns Management (RMA), Multi-source Inventory, Loyalty, RBAC, Partial Shipment, RFQ, Product Configurator, Subscription. Autres fonctions citées sans description : permissions avancées, administrateurs par canal, listes de prix multiples, recherche avancée, One Page Checkout, exécution partielle. Ni comptes d'entreprise isolés, ni module de service client. | oui |
| S2 | https://sylius.com/blog/sylius-plus-module-overview-b2b-suite/ | 2026-10-17 | B2B Suite : Elasticsearch, Advanced Order Management (créer, personnaliser et répéter des commandes), Organization Management (compte maître : facturation, historique, carnets d'adresses partagés), Multiple Pricing Lists (prix par organisation), Quick Shopping (commande en gros sur une page, suggestions par SKU), Multiple Wishlists, couche d'import/export PIM/ERP. **Ne mentionne ni validation d'achat ni crédit.** | oui |
| S3 | https://sylius.com/blog/news/requests-for-quotation-rfq/ | 2026-10-17 | RFQ : demande de devis depuis le panier, offre construite en admin (prix, notes, pièces jointes), acceptation ou négociation, transformation en commande au prix proposé ; fonctionne avec la B2B Suite. | oui |
| S4 | https://sylius.com/blog/sylius-plus-module-overview-advanced-role-based-access-control-module/ | 2026-10-17 | RBAC : rôles, restriction par canal, arbre de permissions, accès par catégorie, vues d'admin dédiées. | oui |
| S5 | https://sylius.com/blog/sylius-plus-module-overview-returns-management-rma/ | 2026-10-17 | RMA : demandes de retour et d'échange depuis le compte client, remboursement, réparation ou remplacement, chat de retour, étiquettes d'expédition. **Ne dit rien du droit de rétractation européen** (ni délai, ni obligation légale). | oui |
| S6 | https://sylius.com/blog/sylius-plus-module-overview-advanced-multi-store/ | 2026-10-17 | Multi-store : unités commerciales, administrateurs par canal, adresses de facturation distinctes, groupes de clientèle (customer pools) par domaine, pays ou unité. | oui |
| S7 | https://sylius.com/blog/2024-rewind-and-a-few-words-about-everything-next/ | 2026-10-17 | « Currently, Sylius Plus allows you to create orders on behalf of customers, delete orders, or manage users. » Cite aussi RFQ, l'édition de commande (annoncée), les abonnements, une couche d'import/export et un SDK d'IA **prévu**. | oui |
| S8 | https://docs.sylius.com/public | 2026-10-17 | Présentation des éditions ; liste RBAC, stock multi-sources, moteur de prix B2B, retours, support. Serveur MCP de la boutique et outils d'IA présentés pour Sylius 2.x sans mention « Plus ». Aucune page de fonction Plus. | oui |
| S9 | https://docs.sylius.com/sylius-plus | 2026-10-17 | Documentation technique de Plus : redirige vers une authentification (HTTP 307). | **non** |
| S10 | https://sylius.com/editions/ et https://sylius.com/plus/features/ | 2026-10-17 | HTTP 404. | **non** |
| S11 | https://sylius.com/wp-content/uploads/2021/06/Sylius-Features-Overview.pdf | 2026-10-17 | PDF de 2021, texte non extractible ; non utilisé. | **non** |
| S12 | https://sylius.com/plus/, https://sylius.com/blog/sylius-plus-module-overview-b2b-suite/, https://docs.sylius.com/public | 2026-12-22 | Relecture pour US-349 : mêmes 11 modules qu'en S1 ; B2B Suite cite une « Import/Export Integration Layer » pour PIM ou ERP (importeurs et exportateurs sur mesure) ; « Audits and health checks » proposés comme **service** d'experts, pas comme logiciel ; serveur MCP de la boutique présenté hors Plus (S8). Rien sur la vérification SIREN/VIES, la facture électronique, l'analyse prédictive, un copilote d'achat ou le passeport produit. | oui |

Conséquence : seule la documentation publique et marketing a pu être lue. « Non couvert » signifie « non documenté publiquement », pas « absent » (même réserve que `docs/plus-overlap.md` du plugin de parc d'équipements). La documentation technique de Plus (S9) reste à relire par l'utilisateur s'il y a accès.

## 2. Inventaire et classement des 33 plugins

Classes : **concurrent** (une fonction de Plus décrite recoupe le plugin), **complémentaire** (le plugin prolonge un composant officiel ou voisin de Plus sans le recouper), **hors périmètre** (aucune fonction de Plus décrite ne recoupe), **à confirmer** (les pages ne tranchent pas ; traité comme « concurrent » pour le ton).

| # | Plugin | Fonction (README) | Écrans | Point de contact avec Plus | Classe | Sources |
|---|--------|-------------------|--------|----------------------------|--------|---------|
| 1 | admin-order-creation | Créer des commandes pour un client depuis l'admin, par le même tunnel que la boutique | admin | Création de commande au nom du client | **concurrent** | S7 |
| 2 | agentic-feeds | Flux produits (Google Merchant, OpenAI, Stripe) et JSON-LD | admin | aucun | hors périmètre | S1 |
| 3 | ai-catalog-copilot | Suggestions d'IA relues (descriptions, SEO, traductions) | admin | SDK d'IA de Plus seulement **prévu** (S7) | hors périmètre | S1, S7 |
| 4 | audit-log | Journal des modifications de l'admin avec diff par champ | admin | aucun journal d'audit décrit | hors périmètre | S1, S4 |
| 5 | b2b-mcp | Outils B2B pour le serveur MCP officiel de Sylius (compte client) | aucun écran propre (outils MCP) | S8 : serveur MCP de la boutique présenté sans mention « Plus » | complémentaire | S8 |
| 6 | bulk-actions | Actions groupées sur les grilles de l'admin | admin | « exécution partielle » n'est pas une action groupée | hors périmètre | S1 |
| 7 | channel-access | Catalogue ouvert, prix masqués ou fermé derrière connexion, par canal | boutique | accès par canal côté admin seulement (S4, S6), pas côté visiteur | hors périmètre | S4, S6 |
| 8 | command-palette | Palette de commandes Ctrl+K dans l'admin | admin | aucun | hors périmètre | S1 |
| 9 | company-accounts | Comptes d'entreprise : acheteurs, rôles, espace entreprise | admin, boutique | Organization Management | **concurrent** | S2 |
| 10 | container-fill | Palettes et camions : règles de remplissage au paiement, jauge | admin, boutique | aucun | hors périmètre | S2 |
| 11 | customer-asset-management | Parc d'équipements du client : modèles d'équipement, parc dans l'espace client, filtre « pièces compatibles » au catalogue (v0.1.0 publiée sur Packagist, installée dans la démo depuis le sprint 21) | « Mon matériel » (`/account/equipment`) et filtre sur la liste d'une catégorie (Claire) | verdict US-054 repris : non couvert, sous réserve de la doc technique | hors périmètre (doute levé par Thibaut le 2026-12-22 : S12 ne décrit aucun parc d'équipements) ; promotion levée par Thibaut le 2026-10-22 | S2, S9, S12 |
| 12 | facturx | Factures Factur-X / ZUGFeRD sur le plugin de facturation officiel | admin (fichiers de facture) | s'appuie sur le plugin officiel ; Plus ne documente pas la facture électronique | complémentaire | S1 |
| 13 | gpsr | Informations GPSR sur les fiches produit | admin, boutique | aucun | hors périmètre | S1 |
| 14 | order-hold | Noyau partagé : commandes impayées retenues sans annulation | aucun | aucun | hors périmètre | S2 |
| 15 | punchout-cxml | PunchOut cXML/OCI depuis les systèmes d'achat | admin, simulateur | l'import/export PIM/ERP de S2 est un autre sujet | hors périmètre | S2 |
| 16 | purchase-approval | Validation d'achat par un approbateur de l'entreprise | admin, boutique | « Advanced Order Management » (S2) ne mentionne pas de validation | **à confirmer** | S2 |
| 17 | quick-order | Commande par code produit, CSV, matrice, recommande | boutique | Quick Shopping et commandes répétées | **concurrent** | S2 |
| 18 | quote-request | Demande de devis B2B et négociation | admin, boutique | Request for Quotation | **concurrent** | S3 |
| 19 | registration-approval | Inscription validée par un administrateur | admin | aucun | hors périmètre | S1, S6 |
| 20 | tier-pricing | Prix dégressifs par quantité | admin, boutique | « Multiple Pricing Lists » : les paliers par quantité ne sont pas décrits | **à confirmer** | S1, S2 |
| 21 | timeline | Chronologie des commandes et clients, notes internes | admin | aucune chronologie décrite | hors périmètre | S1, S7 |
| 22 | trade-credit | Paiement sur compte (net 30) avec plafond de crédit | admin, boutique | S2 ne mentionne pas de crédit | hors périmètre | S2 |
| 23 | webhook-outbox | Webhooks sortants fiables (outbox, signatures, rejeu) | admin | couche d'import/export vers PIM/ERP (S2) : autre mécanisme | complémentaire | S2 |
| 24 | withdrawal | Bouton de rétractation européen (directive 2023/2673) | boutique, admin | RMA (retours) ; le droit de rétractation n'est pas mentionné | **à confirmer** | S5 |
| 25 | company-insights | Tableau de bord des achats d'une entreprise : dépenses sur 12 mois face à l'année précédente, classements des acheteurs, produits et catégories | boutique | Organization Management décrit un « historique » du compte maître (S2) sans tableau de bord des achats | hors périmètre (doute levé par Thibaut le 2026-12-22 : S12 ne décrit aucun tableau de bord des achats) | S1, S2, S12 |
| 26 | b2b-predictive-analytics | Prévision des réapprovisionnements par entreprise et référence (s'appuie sur company-accounts) | admin, boutique | aucun | hors périmètre | S12 |
| 27 | b2b-sales-copilot | Assistant d'achat conversationnel dans l'espace client (adaptateur de rejeu) | boutique | serveur MCP de la boutique présenté hors Plus (S8, S12) | hors périmètre | S8, S12 |
| 28 | company-verification | Contrôle SIREN/SIRET et TVA (VIES) avant validation d'un compte B2B (s'appuie sur company-accounts) | admin | aucune vérification décrite ; dépend de company-accounts, classé concurrent | hors périmètre (Thibaut, 2026-12-22 : publiable, comme company-insights et b2b-predictive-analytics) | S12 |
| 29 | digital-product-passport | Modèle de données de durabilité (ESPR) et page passeport publique | admin, boutique | aucun | hors périmètre | S12 |
| 30 | einvoice-pennylane | Envoi des factures Factur-X à Pennylane (adaptateur d'einvoice-transmission) | admin | aucune facture électronique décrite | hors périmètre | S12 |
| 31 | einvoice-transmission | Port de transmission des factures Factur-X, journal des envois | admin | aucune facture électronique décrite | hors périmètre | S12 |
| 32 | erp-flatfile | Échange de fichiers plats avec un ERP : export CSV des commandes | admin | « Import/Export Integration Layer » pour PIM ou ERP (B2B Suite) | **à confirmer**, traité comme concurrent (Thibaut, 2026-12-22 : non publié) | S2, S12 |
| 33 | platform-health | Sondes de santé de la plateforme, page d'administration, tâches planifiées | admin | « Audits and health checks » : un service d'experts, pas un module | hors périmètre (Thibaut, 2026-12-22 : un logiciel de sondes n'est pas une prestation d'audit) | S12 |

Totaux : concurrent 4 (1, 9, 17, 18), à confirmer 3 (16, 20, 24 ; traités comme concurrent), complémentaire 3 (5, 12, 23), hors périmètre 15 dont les lignes 11 et 25 (doute levé le 2026-12-22). Chaque classe cite au moins une source ci-dessus.

Lignes 26 à 33 ajoutées le 2026-12-22 (US-349, T-349-02) sur S12. Règle rappelée par Thibaut le 2026-12-22 : un plugin qui recoupe Sylius Plus n'est pas publié ; un recouvrement douteux (« à confirmer ») vaut recouvrement tant que Thibaut ne l'a pas levé.

### Questions ouvertes pour l'utilisateur

1. **purchase-approval, tier-pricing, withdrawal** : les pages publiques ne tranchent pas (S2, S5). Traités comme « concurrent » pour le ton. Si vous avez accès à la documentation technique de Plus (S9), un coup d'œil lèverait le doute.
2. **customer-asset-management** et **company-insights** : **tranché le 2026-12-22** par Thibaut, doute levé (S12 ne décrit ni parc d'équipements ni tableau de bord des achats), les deux restent publiés. Question d'origine : **customer-asset-management** et **company-insights** (US-155, ajouté le 2026-10-21) : restent « non couvert, à confirmer » tant que S9 n'est pas relue. Pour company-insights, les pages publiques relues le 2026-10-17 (S1, S2) ne décrivent aucun tableau de bord ni reporting des achats ; ton neutre, aucune mention de Plus dans les textes publiés, aucune communication sur les canaux Sylius.
3. **Phrases existantes qui comparent** : six README publics contiennent déjà une comparaison que la charte interdit (voir section 5). Les corriger est hors du périmètre de ce sprint tant que vous ne l'avez pas décidé ; l'outil les signale en avertissement.

## 3. Critères d'image et plugins sans image

- Vraies captures, prises depuis la démo locale (boutique et admin), ou depuis l'application de test du plugin s'il est absent de la démo (décision D3).
- Un plugin avec écran porte au moins une capture de cet écran, dans `docs/images/` du dépôt ; format JPEG ou PNG, 1280 px de large au plus, sans donnée réelle ni secret (protocole de capture : T-065-02, à affiner dans US-065).
- **Seule exception : `order-hold`** (D7). C'est un noyau sans entité, sans route et sans écran : rien à photographier. `punchout-cxml`, `channel-access`, `registration-approval` et `b2b-mcp` ont un écran (admin, boutique, simulateur) ou une surface visible et sont photographiés ; `customer-asset-management` n'a encore aucun écran (conception) et suit la décision de l'US-065.

## 4. Charte de ton

### Règles communes (toutes classes)

- Décrire ce que fait le plugin, ses limites et sa licence (MIT) ; ne jamais le définir par rapport à un autre produit commercial.
- Interdit dans tout texte publié (README, bloc standard, descriptions de dépôt) :

| FR | EN |
|----|----|
| alternative gratuite, alternative libre, alternative open source à Sylius Plus | free alternative, open-source alternative to Sylius Plus |
| sans payer Sylius Plus, sans Sylius Plus, à la place de Sylius Plus | without paying for Plus, without Sylius Plus, instead of Sylius Plus |
| moins cher, gratuit contrairement à | cheaper, free unlike |
| équivalent de / version libre de (un module de Plus) | equivalent of / open version of (a Plus module) |

- Autorisé : « gratuit et open source », « licence MIT », « natif pour Sylius 2.2 / 2.3 ».
- Autorisé : une mention neutre déjà existante (par ex. « le RBAC de Sylius Plus n'est pas intégré », limite factuelle de compatibilité).
- Aucun lien vers le site de l'utilisateur ni vers sa page contact avant US-068. Rien sur les canaux Sylius.

### Par classe

| Classe | Ton | Formulation autorisée (FR) | Formulation autorisée (EN) |
|--------|-----|----------------------------|----------------------------|
| concurrent, à confirmer | Sobre, factuel, centré sur la fonction ; aucune mention de Plus | « Demandes de devis B2B pour Sylius 2 : le client demande, le marchand négocie, la commande suit. » | "B2B request for quote for Sylius 2: the customer asks, the merchant negotiates, the order follows." |
| complémentaire | Dire ce que l'on étend, avec le nom du composant **officiel ou ouvert** | « Étend le plugin de facturation officiel de Sylius avec le format Factur-X. » | "Extends the official Sylius Invoicing Plugin with the Factur-X format." |
| hors périmètre | Libre, fonctionnel ; aucune précaution particulière | « Journal des modifications de l'admin Sylius 2. » | "Audit log for the Sylius 2 admin." |

Pour « complémentaire », on ne nomme que le composant officiel ou ouvert (plugin de facturation, serveur MCP) ; Plus n'est jamais cité.

### Glossaire FR (cohérence des 24 traductions)

| EN | FR |
|----|----|
| plugin | plugin |
| back office / admin | back-office / administration |
| storefront / shop | boutique |
| channel | canal |
| cart | panier |
| checkout | tunnel de commande |
| order | commande |
| customer | client |
| buyer | acheteur |
| merchant | marchand |
| quote / request for quote (RFQ) | devis / demande de devis |
| company account | compte d'entreprise |
| trade credit | crédit client (paiement sur compte) |
| approval | validation |
| webhook | webhook |
| audit log | journal d'audit |
| grid | grille |
| bulk action | action groupée |
| feature flag | indicateur de fonctionnalité |
| rate limiting | limitation de débit |
| requirements | prérequis |
| installation | installation |
| configuration | configuration |
| testing | tests |
| licence | licence |
| limits / known limitations | limites / limitations connues |
| free and open source | gratuit et open source |

Règles de traduction : accents obligatoires ; guillemets français « » en prose ; blocs de code, commandes, identifiants (classes, routes, services, variables, clés de configuration), URL, badges et noms de fichiers restent identiques à l'anglais ; titres traduits mais même hiérarchie ; liens d'ancrage réécrits vers les titres français ; tableaux : mêmes colonnes et mêmes lignes.

## 5. Phrases existantes qui comparent (à décider)

| Dépôt | Ligne du README anglais | Texte |
|-------|-------------------------|-------|
| admin-order-creation | 10 | « …the feature is otherwise only part of the paid Sylius Plus. » |
| company-accounts | 9-10 | « …an MIT alternative … for merchants without Sylius Plus… » |
| purchase-approval | 11-12 | « An MIT alternative … for merchants without Sylius Plus. » |
| quote-request | 11 | « …the only quote feature is the paid Sylius Plus RFQ module… » |
| tier-pricing | 10 et 285 | « …the Sylius Plus / Elesto engines are proprietary » ; limite sur les listes de prix de Plus |
| customer-asset-management | 10 et 17 | « Promotion … suspended … Sylius Plus » ; lien vers `docs/plus-overlap.md` (« comparison with Sylius Plus ») |

> **Mise à jour du 2026-10-22 (décision de Thibaut)** : la suspension de promotion du plugin parc d'équipements est levée (aucun recoupement avec Sylius Plus documenté). Les textes publics ne comparent pas avec Sylius Plus : la mention « Promotion … suspended » du README du plugin et `docs/plus-overlap.md` sont à neutraliser par la tâche T-TECH-06 du sprint 21 (le dépôt du plugin n'a pas été modifié au planning).

Les traductions françaises restent fidèles au texte anglais. Si vous décidez de neutraliser ces phrases, ce sera une modification des README anglais (et des traductions) dans la même branche `docs/readme-fr-demo`.

Les lignes « Sylius Plus RBAC is not integrated » (limites de compatibilité) sont des mentions neutres et restent.

## 6. Outil `bin/vitrine-readme` et état de la livraison (US-064, US-067)

### Outil

- `php bin/vitrine-readme apply <dépôt>...` : ajoute le lien de langue (`> English: ...` / `> Français : ...`, en tête) et le bloc standard « Démo B2B » / « B2B demo » (avant la section Licence, sinon en fin de fichier) à `README.md` et `README.fr.md`. Idempotent ; le `README.fr.md` doit exister. Le bloc est borné par `<!-- vitrine:demo-b2b:start -->` et `<!-- vitrine:demo-b2b:end -->`.
- `php bin/vitrine-readme --check [--root=DIR] [--ref=REF] [--strict] [plugin...]` : lecture seule, sur les 24 dépôts. `--ref=docs/readme-fr-demo` lit les fichiers de la branche sans rien extraire.
- Contrôles : `README.fr.md` présent ; lien de langue ; bloc présent, unique et identique au texte de référence (un seul lien autorisé : le dépôt public de la démo, `https://github.com/thibmonier/sylius-b2b-demo`, aucun lien de site ni de contact) ; mêmes niveaux de titres ; blocs de code identiques ; mêmes tableaux (lignes et colonnes) ; mêmes cibles de liens dans le même ordre ; ancres internes qui visent un titre existant ; termes interdits de la charte (erreur, avec fichier et ligne) ; phrases existantes qui comparent avec Plus (avertissement, erreur avec `--strict`).
- Code : `src/Demo/Vitrine/` (hors conteneur Symfony), tests : `tests/Unit/Bin/VitrineReadmeTest.php`.

### Branches `docs/readme-fr-demo` (locales, rien n'est poussé)

Chaque branche part de `origin/main` après `git fetch`, contient un commit (`docs(readme): add French README and demo reference`) et deux fichiers (`README.md`, `README.fr.md`). Elles ont été créées avec `git worktree` : la branche courante des dépôts n'a pas changé (9 sur `main`, 15 sur une branche de travail non mergée, inchangées). Les worktrees ont été retirés ; les branches restent.

| Plugin | Commit |
|--------|--------|
| admin-order-creation | `056811a` |
| agentic-feeds | `2b47b9e` |
| ai-catalog-copilot | `3af13aa` |
| audit-log | `e4fe7ce` |
| b2b-mcp | `dc5fa7d` |
| bulk-actions | `def3bf9` |
| channel-access | `0481517` |
| command-palette | `077cef7` |
| company-accounts | `500cd32` |
| container-fill | `49b1e5b` |
| customer-asset-management | `899d96e` |
| facturx | `9f95233` |
| gpsr | `9b7343b` |
| order-hold | `b5df65a` |
| punchout-cxml | `7275135` |
| purchase-approval | `c92f72c` |
| quick-order | `539f7eb` |
| quote-request | `5dbbb1b` |
| registration-approval | `64a92a1` |
| tier-pricing | `5fa54ad` |
| timeline | `2efc283` |
| trade-credit | `a49fcf8` |
| webhook-outbox | `22626e1` |
| withdrawal | `b0cfd2c` |

`bin/vitrine-readme --check --ref=docs/readme-fr-demo --strict` : 24 dépôts, 0 erreur, 0 avertissement. Les 11 phrases qui comparaient avec Plus (section 5) ont été retirées sur décision de l'utilisateur (D2) : 6 dépôts, un second commit chacun qui les liste (admin-order-creation `bf757b1`, company-accounts `1f4d1f2`, purchase-approval `f91c6af`, quote-request `246e662`, tier-pricing `7b481e1`, customer-asset-management `e79b228`). `docs/plus-overlap.md` de customer-asset-management n'a pas été touché.

### Note de GO (T-067-04)

- **CI attendue** : les 24 dépôts n'ont qu'un workflow `build.yaml` (plus `symfony-ai-next.yaml` pour ai-catalog-copilot), avec `paths-ignore: ["*.md"]` sur `push` et `pull_request`. Une PR qui ne change que `README.md` et `README.fr.md` ne lance donc **aucun** contrôle. Si la protection de branche d'un dépôt exige le contrôle `build`, il restera « en attente » et le merge demandera l'accord de l'utilisateur. La protection de branche n'a pas été lue (aucune action GitHub dans cette étape) : à relever avant le GO.
- **Ordre de merge** : indifférent, les 24 branches sont indépendantes (aucune ne touche au code). Ordre alphabétique proposé.
- **Avant l'ouverture des PR** : rien n'est poussé. Les captures (US-065, T-065-06) s'ajouteront sur ces mêmes branches.
- **Dépôts écartés** : aucun. Quatre dépôts (`command-palette`, `gpsr`, `timeline`, `withdrawal`) contiennent des `.DS_Store` non suivis ; ils n'ont pas été touchés (le travail s'est fait dans un worktree séparé).
- **À relire dans les PR** : les 6 dépôts de la section 5 (phrases retirées).

## 7. Marketplace Sylius (US-349)

Relevé du 2026-12-22 (T-349-01), en lecture seule : https://addons.sylius.com/en_US/vendors/tmonier (public) et le back-office vendeur (`/en_US/vendor/product-listings`), compte de Thibaut. **22 fiches publiées, toutes actives, gratuites, Sylius 2.2** ; aucun brouillon dans le back-office.

| Situation | Plugins |
|-----------|---------|
| Publiés (22) | agentic-feeds, ai-catalog-copilot, audit-log, b2b-mcp, b2b-predictive-analytics, b2b-sales-copilot, bulk-actions, channel-access, command-palette, company-insights (« B2B Purchasing Dashboard »), container-fill (« Pallet & Truckload Builder »), customer-asset-management (« Customer Equipment & Compatible Parts »), digital-product-passport, einvoice-transmission, facturx, gpsr, order-hold, punchout-cxml, registration-approval, timeline, trade-credit, webhook-outbox |
| Non publiés, exclus : concurrent (4) | admin-order-creation, company-accounts, quick-order, quote-request |
| Non publiés, exclus : à confirmer (3) | purchase-approval, tier-pricing, withdrawal |
| Non publiés, exclus : à confirmer, décision du 2026-12-22 (1) | erp-flatfile (ligne 32) |
| Non publiés, à publier après GO sur les textes (3) | company-verification, einvoice-pennylane, platform-health (lignes 28, 30, 33) |

Fiches en retard : seule la fiche facturx affiche une version (« Latest version v1.3.0 »), à jour face à Packagist (v1.3.0). Les autres fiches n'affichent pas de version : rien à comparer. **Reste ouvert** : les descriptions des 19 fiches non ouvertes n'ont pas été relues face aux README ; à faire avant de clore US-349 (avec la vérification en ligne de T-349-04).

**Dépôt du 2026-12-22 (T-349-04)**, après le GO de Thibaut sur `docs/marketplace-fiches.md` : Company Verification (SIREN/SIRET & VIES) (fiche 602), E-Invoice Pennylane (603) et Platform Health (604) créées dans le back-office, actives, logo `spec_mesa_transparancy.png` comme les 22 autres, Sylius 2.2 et 2.3. Les aperçus de brouillon rendent les cinq rubriques et les captures. Les pages publiques répondaient encore 404 le 2026-12-22 et la page vendeur comptait toujours 22 plugins : les fiches attendent leur mise en ligne côté Marketplace. **Vérification en ligne à refaire** avant de clore US-349.

Gabarit d'une fiche (relevé sur facturx, agentic-feeds, gpsr) : titre, image produit, description courte, « The problem », « Features », « Installation » (`composer require tmonier/…`), « Compatibility », « Languages », « Categories / tags », lien « Access the Demo » vers la page des plugins de la démo, lien « Read the Documentation » vers le dépôt GitHub, licence MIT.

## Intégrations et état (US-108, sprint 20)

La page `/{locale}/integrer` (guide d'intégration) liste les intégrations (ERP, PIM, transporteurs, facture électronique, portails d'achat, grands comptes, assistants IA, parc d'équipements) avec leur état : disponible, en cours, à venir ou non fourni. Source : `config/demo/integrations.yaml`, chaque entrée pointant un plugin de `config/demo/plugins.yaml` ; l'état est déduit du statut du plugin (publié, installé), jamais saisi deux fois. `IntegrationMap::inconsistencies()` échoue si l'état déclaré s'écarte de celui du plugin (par exemple un plugin publié déclaré « à venir »). Une intégration sans plugin est « non fournie » et renvoie vers le README du plugin Webhook Outbox (contrat d'événements). Aucun bouton de contact ; textes dans `translations/integrate.{fr,en}.yaml`, contrôlés par `PublicTextCharter` (aucune formulation commerciale).

