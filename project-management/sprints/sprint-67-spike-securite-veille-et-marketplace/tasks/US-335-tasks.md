# US-335 — Veille : la section « Images Docker » lit les images réellement utilisées : tâches

> Story : [US-335](../../../backlog/user-stories/US-335.md) · 3 points · Should · Dépôt : `sylius-b2b-demo` · Passe avant US-348 et T-TECH-67-04 (même fichier `VersionsReport.php`)

| ID | Type | Contenu | Heures | Dépend de | Statut |
|----|------|---------|--------|-----------|--------|
| T-335-01 | [TEST] | Lecteur des références d'images (`docker/Dockerfile` : `ARG …_IMAGE=`, `FROM`, `COPY --from=` ; `image:` de `ci.yaml`), étapes internes ignorées, empreinte relevée ; une ligne de test par scénario avec des fichiers d'exemple ; rouge vu en CI d'abord | 3 h | — | 🔲 À faire |
| T-335-02 | [BE] | Section « Images Docker » reliée aux PR Dependabot ouvertes (« en retard » avec le lien, sinon « à jour selon Dependabot »), image non figée signalée, fichier absent dit ; `getDockerImages()` retirée | 1 h | T-335-01 | 🔲 À faire |
| T-335-03 | [DOC] | `docs/stack-versions.md`, `proof.json` rafraîchi, veille relancée à la main et relue (FrankenPHP en `1-php8.6-bookworm`) | 1 h | T-335-02 | 🔲 À faire |

**Total** : 5 h.
