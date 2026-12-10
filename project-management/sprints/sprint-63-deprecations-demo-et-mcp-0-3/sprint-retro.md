# Rétrospective du sprint 63

**Directive fondamentale** : « Quoi que nous découvrions, nous comprenons et croyons sincèrement que chacun a fait du mieux qu'il pouvait, compte tenu de ce qu'il savait à ce moment-là, de ses compétences et capacités, des ressources disponibles et de la situation. »

Entrée principale : [sprint-review.md](./sprint-review.md). Bilan du sprint :
- 6 points sur 6, exécutés du 2026-12-07 au 2026-12-10 ;
- deux dépôts, la démo et le plugin MCP ;
- une release (b2b-mcp v2.0.0) ;
- quatre déploiements réussis du premier coup ;
- deux demandes de Thibaut en cours de route : la sécurité de FrankenPHP et la veille #269.

Format : ce qui a marché, ce qui a coûté, actions SMART (comme aux sprints 56 à 62).

## Suivi des actions du sprint 62

| ID | Appliquée ? | Preuve |
|----|-------------|--------|
| A-62-1 (run planifié MCP du 2026-12-05) | Oui | Run [47499657851](https://github.com/thibmonier/sylius-b2b-mcp-plugin/actions/runs/47499657851) vert, US-326 « done » le 2026-12-07 (#266) |
| A-62-2 (dépréciations qui nomment `App\`) | Oui | #268 : rouge 48006414311, vert 48043889350 ; part de la démo sur `main` passée de 0 à 69 |
| A-62-3 (PHPStan sur Symfony bas et haut avant un rouge) | Oui | Rouge MCP `084a8ed` (run 47872942386) : aucun job de matrice arrêté avant PHPUnit |

## Ce qui a bien marché

- **Une mesure avant de s'engager :** T-275-01, bornée à 3 h, a chiffré la montée MCP à environ 4 points. Le redécoupage (plugin, puis démo) a été décidé le premier jour, sans dépassement.
- **A-62-2 a tout de suite payé :** 69 dépréciations de la démo, invisibles jusque-là, sont maintenant comptées du bon côté.
- **La sécurité de l'image, traitée en un jour :** évaluation des trois avis FrankenPHP (aucun atteignable), puis montée, puis vérification en prod.
- **Le scan Trivy a fait son travail :** il a arrêté `main` sur une CVE critique que le cache apt aurait laissée passer en silence.
- **Une PR de la démo à la fois**, tenu sur les 9 PR du sprint (#265 à #274, hors #269 qui est une issue).

## Ce qui a coûté

- **Le cache de la couche apt a masqué un correctif de sécurité.** Cinq pourquoi :
  1. Pourquoi `main` était-il rouge après #272 ? Le scan a trouvé `linux-libc-dev` 6.1.192-3, vulnérable à CVE-2026-139281.
  2. Pourquoi cette version, alors que le `Dockerfile` fait `apt-get install --only-upgrade` ? La couche venait du cache de build.
  3. Pourquoi du cache ? `APT_SECURITY_REFRESH` n'avait pas changé depuis le 2026-11-27.
  4. Pourquoi ne change-t-il pas tout seul ? C'est une date posée à la main, lors d'un correctif.
  5. **Cause racine :** rien ne renouvelle la couche apt quand Debian publie un correctif. Le scan s'en aperçoit, mais seulement après la fusion, et Railway a déjà déployé.
- **Rector a échappé à la vérification locale :** la règle 31 nomme PHPStan et ECS, pas Rector, alors que la CI le lance dans le même job. Une montée de PHPStan touche les deux.
- **16 plugins rouges pendant 5 jours :** le rapport de veille les listait le 2026-12-07 sans dire pourquoi. Le tri (étape en échec, version de PHPStan) a pris quelques minutes une fois lancé, mais personne ne l'avait demandé.
- **Tests unitaires locaux inexploitables dans l'image Alpine** (46 erreurs, 11 échecs dus à l'image). Le piège est connu, mais il oblige à attendre la CI pour tout jugement.

## Actions (SMART), approuvées par Thibaut le 2026-12-10

| ID | Action | Responsable | Échéance | Mesure | Statut |
|----|--------|-------------|----------|--------|--------|
| A-63-1 | Vérification locale d'avant-push : `vendor/bin/rector process --dry-run` s'ajoute à PHPStan et ECS dans la règle 31, avec son code de sortie lu | orchestrateur | consigne du sprint 64 | aucun run de PR du sprint 64 en échec sur Rector seul | approuvée, consigne du sprint 64 |
| A-63-2 | Le job hebdomadaire de veille met à jour `APT_SECURITY_REFRESH` quand Trivy trouve un correctif Debian non appliqué dans l'image de `main`, ou le signale dans l'issue de veille ; avec un test rouge avant le correctif (règle 39) | orchestrateur | sprint 64 | une CVE corrigée par Debian apparaît dans l'issue de veille avant toute fusion | approuvée, tâche du sprint 64 |
| A-63-3 | La section « main rouge » du rapport de veille indique pour chaque plugin l'étape en échec et la date du premier run rouge | orchestrateur | sprint 64 | l'issue de veille de la semaine 51 ou 52 donne ces deux informations pour chaque plugin rouge | approuvée, sprint 64 |

## ROTI

**5/5**, donné par Thibaut le 2026-12-10.

## Décision de Thibaut du 2026-12-10

Les 69 dépréciations de la démo, visibles sur `main` depuis A-62-2, sont traitées au sprint 64 : [US-332](../../backlog/user-stories/US-332.md).
