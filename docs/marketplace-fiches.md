# Fiches Marketplace Sylius : brouillons (US-349, T-349-03)

Brouillons des trois fiches à publier sur https://addons.sylius.com (vendeur `tmonier`), d'après le relevé et les décisions du 2026-12-22 (`docs/vitrine-plugins.md`, section 7). Gabarit : les fiches publiées (titre, description courte, « The problem », « Features », « Installation », « Compatibility », « Languages », catégories), en anglais comme elles. Charte de ton (section 4) : aucune comparaison avec Sylius Plus, aucune promesse que le code ne tient pas. Tous les faits viennent du README et du `composer.json` de chaque plugin.

**Statut : GO de Thibaut le 2026-12-22 ; fiches déposées le 2026-12-22 (602, 603, 604), en attente de mise en ligne côté Marketplace.** Revue CodeRabbit du 2026-12-22 : deux étapes d'installation manquaient (liaison du jeton Pennylane, cron de `tmonier:health:record`), corrigées ici et, sur GO de Thibaut du 2026-12-22, dans les fiches 603 et 604 (aperçus vérifiés). Catégories retenues dans le formulaire : Integrations (company-verification) ; Accounting & Finance et Integrations (einvoice-pennylane) ; Dev tools (platform-health).

Champs communs aux trois fiches : gratuit (Free, open source), licence MIT, Sylius 2.2, lien « Access the Demo » vers https://sylius-b2b.thibaut-monier.fr/en_US/plugins, lien « Read the Documentation » vers le dépôt GitHub, image produit : la même famille visuelle que les fiches existantes (à fournir ; captures citées par fiche).

---

## 1. Company Verification (SIREN/SIRET & VIES)

- **Dépôt** : https://github.com/thibmonier/sylius-company-verification-plugin · **Paquet** : `tmonier/sylius-company-verification-plugin` · **Version** : v0.2.0
- **Image** : `docs/images/admin-company-verification.png` du dépôt (page entreprise : badge, nom et adresse retournés, sources, bouton « Verify again »)
- **Catégories** : B2B, Customers, Compliance, Integrations, France

**Short description**

Before you approve a B2B account, see whether its SIREN/SIRET exists in the French business register and whether its EU VAT number is valid in VIES.

**The problem**

A B2B shop approves company accounts by hand. Checking a registration number or a VAT number means copying it into two public websites, one company at a time, and keeping no trace of what was answered.

**Features**

- Format check when the company is saved: a SIREN or SIRET with a wrong Luhn key, or a malformed VAT number, is refused.
- Business register lookup in the French API Recherche d'entreprises: active, closed or not found.
- VAT number check in VIES, through the REST API of the European Commission.
- Automatic request when a company is created or its identifiers change, asynchronous when you route the message to a transport.
- History of every run, with the identifiers as checked, the sources and the date.
- Badge in the company edit page, statuses in words (not by colour alone), and a "Verify again" button.
- A service that does not answer gives "not verified (service unavailable)", never "invalid".
- Only public company identifiers are sent; raw responses are never stored.
- Console command to retry the companies never verified.

**Installation**

1. Install and configure `tmonier/sylius-company-accounts-plugin` first, then `composer require tmonier/sylius-company-verification-plugin`.
2. Register `Tmonier\SyliusCompanyVerificationPlugin\TmonierSyliusCompanyVerificationPlugin` in `config/bundles.php`.
3. Import the plugin's `config/config.yaml` and its routes.
4. Run `bin/console doctrine:migrations:migrate`.

**Compatibility** : Sylius 2.2.9+ and 2.3; PHP 8.2+; Symfony 6.4 and 7.4; requires `tmonier/sylius-company-accounts-plugin` ^1.3 and Symfony Messenger.

**Languages** : English, French.

---

## 2. E-Invoice Pennylane

- **Dépôt** : https://github.com/thibmonier/sylius-einvoice-pennylane-plugin · **Paquet** : `tmonier/sylius-einvoice-pennylane-plugin` · **Version** : v0.1.0
- **Image** : aucune capture (le plugin n'a pas d'interface) ; image produit seule
- **Catégories** : Invoicing, E-invoicing, Accounting, Integrations, France

**Short description**

Send the Factur-X invoices of your Sylius shop to Pennylane: the customer is found or created, then the invoice is imported through the Pennylane Company API v2.

**The problem**

Your invoices are generated as Factur-X in Sylius, and your accounting lives in Pennylane. Without an adapter, each invoice is downloaded and uploaded by hand, and each new customer created twice.

**Features**

- Adapter for `tmonier/sylius-einvoice-transmission-plugin`: the invoice is sent when it is generated, through its idempotent listener, and every send is written in its journal.
- Customer found by a stable external reference (the SIREN for a company), created in Pennylane when missing, never created twice.
- Factur-X PDF imported in Pennylane for that customer.
- Every failure becomes a status and a message of the journal (token refused, rate limit, Pennylane unavailable, request refused), with the HTTP status only: never the token or the request body.
- No hidden retry: a failed send is relaunched explicitly.
- API token read from the environment, never stored in the code.

**No regulatory promise** : this plugin is a technical building block that calls an API. It does not make an invoice compliant, and it does not state that Pennylane is an approved e-invoicing platform. Check the Pennylane sandbox before relying on it (the README lists what is not confirmed yet).

**Installation**

1. Install and configure `tmonier/sylius-einvoice-transmission-plugin` first, then `composer require tmonier/sylius-einvoice-pennylane-plugin`.
2. Register `Tmonier\SyliusEinvoicePennylanePlugin\TmonierSyliusEinvoicePennylanePlugin` in `config/bundles.php`.
3. Put the token in the environment (`PENNYLANE_API_TOKEN`, scopes `customer_invoices:all` and `customers:all`).
4. In `config/packages/tmonier_einvoice_pennylane.yaml`, set the Pennylane adapter as the `transmitter` of the transmission plugin and bind the token: `tmonier_einvoice_pennylane.api_token: '%env(PENNYLANE_API_TOKEN)%'` (without it every send ends in `error`).

**Compatibility** : Sylius 2.2.9+ and 2.3; PHP 8.2+; Symfony 6.4 and 7.4; requires `tmonier/sylius-einvoice-transmission-plugin` ^0.2 (which needs `tmonier/sylius-facturx-plugin`) and a Pennylane account with API access.

**Languages** : no user interface (messages of the journal in English).

---

## 3. Platform Health

- **Dépôt** : https://github.com/thibmonier/sylius-platform-health-plugin · **Paquet** : `tmonier/sylius-platform-health-plugin` · **Version** : v0.9.0
- **Images** : `docs/screenshots/platform-health-en-light.png` (page) et `docs/screenshots/platform-health-dashboard-en-light.png` (panneau du tableau de bord)
- **Catégories** : Administration, Monitoring, Developer tools, Operations

**Short description**

Platform health for Sylius 2: a probe contract you implement in a few lines, a runner that a faulty probe can never break, an administration page and a dashboard panel.

**The problem**

"Is everything fine?" has no answer in the Sylius administration. Pending migrations, stuck queues, scheduled tasks that stopped, a framework nearing its end of support: each one is found late, by hand, often by a customer.

**Features**

- Administration page (Configuration > Platform health): one summary per category, the most severe first, and the detail of every probe with an action link.
- Dashboard panel that answers "is everything fine?" without a click, and never makes the dashboard wait.
- Eight environment probes and seven data probes, read-only, with no network call, plus a heartbeat of the scheduled tasks.
- A probe contract to write your own checks; a probe that fails or runs too long never breaks the page.
- Console command `tmonier:health:check` (JSON output for monitoring), and a 30-day history of each probe written by `tmonier:health:record` from your cron.
- Sensitive values masked (credentials, tokens, paths, stack traces) whatever a probe returns.
- Access guarded by a dedicated role you can require in production.
- Accessible: statuses spelled out, never by colour alone (WCAG 2.2 AA), light and dark themes.

**Installation**

1. `composer require tmonier/sylius-platform-health-plugin`
2. Register `Tmonier\SyliusPlatformHealthPlugin\TmonierSyliusPlatformHealthPlugin` in `config/bundles.php`.
3. Import the plugin's routes.
4. Run `bin/console doctrine:migrations:migrate` (history table).
5. Schedule `tmonier:health:record` in the host cron (for example every hour): it writes the 30-day history; visiting the page records nothing.

**Compatibility** : Sylius 2.2.9+ and 2.3; PHP 8.2+.

**Languages** : English, French.
