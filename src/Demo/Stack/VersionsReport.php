<?php

declare(strict_types=1);

namespace App\Demo\Stack;

/**
 * US-239: generates a weekly Markdown report of the demo's stack versions.
 * Compares installed versions (composer.lock, package.json) against the latest
 * published versions and reports outdated dependencies, Docker images, and open
 * Dependabot PRs.
 */
final readonly class VersionsReport
{
    public function __construct(
        private OutdatedSource $source,
        private \DateTimeImmutable $now = new \DateTimeImmutable(),
        private ?PluginRepositoriesSource $plugins = null,
        private string $owner = 'thibmonier',
        private ?PhpUpgradeWatchSource $phpUpgrade = null,
        private IgnoredUpdates $ignored = new IgnoredUpdates(),
        private ?ImageSecurityFixesSource $imageFixes = null,
        private ?DockerImagesSource $dockerImages = null,
        private ?PluginVersionLagSource $pluginVersions = null,
        private ?WorkaroundsFile $workarounds = null,
        private ?UpstreamStatus $upstream = null,
    ) {
    }

    public function generate(): string
    {
        // ISO year and week ("o-W"): the calendar year ("Y") is wrong around January 1st.
        $weekNumber = $this->now->format('o-W');
        $date = $this->now->format('Y-m-d');

        $sections = [
            $this->header($weekNumber, $date),
            $this->composerSection(),
            $this->npmSection(),
            $this->dockerSection(),
        ];
        // A-63-2: a Debian fix missing from the image is read next to the images, before a merge makes the image scan red.
        if (null !== $this->imageFixes) {
            $sections[] = (new ImageSecurityFixesSection())->render($this->imageFixes);
        }
        $sections[] = $this->dependabotSection();
        // A-66-2: an exclusion waiting for an upstream fix is read every week, next to the Dependabot pull requests.
        if (null !== $this->workarounds && null !== $this->upstream) {
            $sections[] = (new PendingWorkaroundsSection($this->upstream))->render($this->workarounds->read());
        }
        $sections[] = $this->majorUpgradeDraftsSection();
        if (null !== $this->plugins) {
            $sections[] = (new PluginsWatchSection($this->owner))->render($this->plugins->statuses());
        }
        if (null !== $this->pluginVersions) {
            $sections[] = (new PluginsPackagistSection())->render($this->pluginVersions->lags());
        }
        if (null !== $this->phpUpgrade) {
            $sections[] = (new PhpUpgradeWatchSection())->render($this->phpUpgrade);
        }

        return implode("\n\n", $sections);
    }

    private function header(string $weekNumber, string $date): string
    {
        return <<<MARKDOWN
# Veille des versions — semaine {$weekNumber}

Date de génération : {$date}
MARKDOWN;
    }

    private function composerSection(): string
    {
        $outdated = $this->source->getComposerOutdated();

        $patches = [];
        $minors = [];
        $majors = [];

        foreach ($outdated as $package) {
            if ($this->ignored->ignores('composer', $package['name'])) {
                continue;
            }
            // Skip packages that are already up to date
            if ('up-to-date' === $package['latest-status'] || $package['version'] === $package['latest']) {
                continue;
            }

            $item = sprintf('- [ ] %s : %s → %s', $package['name'], $package['version'], $package['latest']);

            // latest-status tells whether the update fits the constraint, not its type: compare the versions.
            match (SemverUpdate::type($package['version'], $package['latest'])) {
                'patch' => $patches[] = $item,
                'minor' => $minors[] = $item,
                'major' => $majors[] = $item,
            };
        }

        return $this->renderDependencySection('Dépendances Composer', 'composer', $patches, $minors, $majors);
    }

    private function npmSection(): string
    {
        $outdated = $this->source->getNpmOutdated();

        $patches = [];
        $minors = [];
        $majors = [];

        foreach ($outdated as $name => $info) {
            if ($this->ignored->ignores('npm', $name)) {
                continue;
            }
            // npm reports no "current" for a package that is not installed (no node_modules): nothing to compare.
            if (!isset($info['current'])) {
                continue;
            }
            $current = $info['current'];
            $latest = $info['latest'];

            // Skip if already at latest
            if ($current === $latest) {
                continue;
            }

            $item = sprintf('- [ ] %s : %s → %s', $name, $current, $latest);

            match (SemverUpdate::type($current, $latest)) {
                'patch' => $patches[] = $item,
                'minor' => $minors[] = $item,
                'major' => $majors[] = $item,
            };
        }

        return $this->renderDependencySection('Dépendances npm', 'npm', $patches, $minors, $majors);
    }

    /**
     * @param list<string> $patches
     * @param list<string> $minors
     * @param list<string> $majors
     */
    private function renderDependencySection(string $title, string $ecosystem, array $patches, array $minors, array $majors): string
    {
        $patchesText = [] === $patches ? "Aucune mise à jour corrective\n" : implode("\n", $patches) . "\n";
        $minorsText = [] === $minors ? "Aucune mise à jour mineure\n" : implode("\n", $minors) . "\n";
        $majorsText = [] === $majors ? "Aucune mise à jour majeure\n" : implode("\n", $majors) . "\n";

        $ignored = $this->ignored->lines($ecosystem);
        $ignoredText = [] === $ignored ? "Aucune exclusion\n" : implode("\n", $ignored) . "\n";

        return <<<MARKDOWN
## 📦 {$title}

### Mises à jour correctives (patch)
{$patchesText}
### Mises à jour mineures (minor)
{$minorsText}
### Mises à jour majeures (major)
{$majorsText}
### Mises à jour volontairement ignorées
{$ignoredText}
MARKDOWN;
    }

    private function dockerSection(): string
    {
        // US-335: without a source (a test of another section), the section says the images were not read.
        return (new DockerImagesSection())->render($this->dockerImages?->images(), $this->source->getDependabotPRs(), $this->ignored->lines('docker'));
    }

    private function dependabotSection(): string
    {
        $prs = $this->source->getDependabotPRs();

        if ([] === $prs) {
            $prsText = "Aucune PR Dependabot ouverte\n";
        } else {
            $prsText = '';
            foreach ($prs as $pr) {
                $prsText .= sprintf("- #%d : %s\n", $pr['number'], $pr['title']);
            }
        }

        return <<<MARKDOWN
## 🔄 PR Dependabot ouvertes

{$prsText}
MARKDOWN;
    }

    private function majorUpgradeDraftsSection(): string
    {
        $outdated = $this->source->getComposerOutdated();
        $drafts = [];

        foreach ($outdated as $package) {
            if ($this->ignored->ignores('composer', $package['name'])) {
                continue;
            }
            if ($package['version'] !== $package['latest'] && 'major' === SemverUpdate::type($package['version'], $package['latest'])) {
                $draft = $this->generateStoryDraft($package);
                $drafts[] = $draft;
            }
        }

        $draftsText = [] === $drafts ? "Aucune montée majeure bloquée pour le moment.\n" : implode("\n\n---\n\n", $drafts) . "\n";

        return <<<MARKDOWN
## 📝 Brouillons de stories pour montées majeures

{$draftsText}
MARKDOWN;
    }

    /** @param array{name: string, version: string, latest: string, latest-status: string} $package */
    private function generateStoryDraft(array $package): string
    {
        $name = $package['name'];
        $current = $package['version'];
        $target = ltrim($package['latest'], 'v');

        $whyNot = $this->source->getComposerWhyNot($name, $target);

        return <<<MARKDOWN
### Story : Montée {$name} v{$target}

**En tant que** Thibaut
**Je veux** monter {$name} en v{$target}
**Afin de** bénéficier des dernières fonctionnalités et corrections de sécurité

**Contexte** :
Version actuelle : {$current}
Version cible : {$target}
Contrainte bloquante :
```
{$whyNot}
```

**Risques** :
- Breaking changes potentiels
- Impact sur les tests
- Impact sur les autres dépendances

**Critères de fin** :
- [ ] Package mis à jour en v{$target}
- [ ] Tests verts
- [ ] Aucune régression constatée
- [ ] Documentation mise à jour si nécessaire
MARKDOWN;
    }
}
