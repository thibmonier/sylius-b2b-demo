<?php

declare(strict_types=1);

namespace App\Tests\Unit\Stack;

use App\Demo\Stack\DeclaredDockerImages;
use App\Demo\Stack\IgnoredUpdates;
use App\Demo\Stack\PluginRepositoriesSource;
use App\Demo\Stack\PluginRepositoryStatus;
use App\Demo\Stack\PluginVersionLag;
use App\Demo\Stack\PluginVersionLagSource;
use App\Demo\Stack\UpstreamStatus;
use App\Demo\Stack\VersionsReport;
use App\Demo\Stack\WorkaroundsFile;
use PHPUnit\Framework\TestCase;

/**
 * US-239: unit tests for VersionsReport.
 * Tests the behavior with fixture data (not the shell commands).
 */
final class VersionsReportTest extends TestCase
{
    private function fixturesDir(): string
    {
        return \dirname(__DIR__, 2) . '/Fixtures/Stack';
    }

    public function testComposerPatchUpdateIsClassifiedCorrectly(): void
    {
        $composerJson = (string) file_get_contents($this->fixturesDir() . '/composer-outdated-sample.json');
        $source = FakeOutdatedSource::fromJson($composerJson, '{}', '[]');
        $report = new VersionsReport($source);

        $output = $report->generate();

        self::assertStringContainsString(
            '- [ ] vendor/patch-update : 7.1.0 → 7.1.3',
            $output,
            'Patch update (7.1.0 → 7.1.3) must be classified under "Mises à jour correctives (patch)"',
        );

        self::assertStringContainsString(
            '### Mises à jour correctives (patch)',
            $output,
        );
    }

    public function testComposerMinorUpdateIsClassifiedCorrectly(): void
    {
        $composerJson = (string) file_get_contents($this->fixturesDir() . '/composer-outdated-sample.json');
        $source = FakeOutdatedSource::fromJson($composerJson, '{}', '[]');
        $report = new VersionsReport($source);

        $output = $report->generate();

        $patchSection = $this->extractSection($output, 'Mises à jour correctives (patch)');
        $minorSection = $this->extractSection($output, 'Mises à jour mineures (minor)');
        $majorSection = $this->extractSection($output, 'Mises à jour majeures (major)');

        $minorLine = '- [ ] vendor/minor-update : 7.1.0 → 7.2.0';

        self::assertStringContainsString(
            $minorLine,
            $minorSection,
            'Minor update must be in the minor section',
        );

        self::assertStringNotContainsString(
            $minorLine,
            $patchSection,
            'Minor update must NOT be in the patch section',
        );

        self::assertStringNotContainsString(
            $minorLine,
            $majorSection,
            'Minor update must NOT be in the major section',
        );
    }

    public function testComposerMajorUpdateGeneratesStoryDraft(): void
    {
        $composerJson = (string) file_get_contents($this->fixturesDir() . '/composer-outdated-sample.json');
        $source = FakeOutdatedSource::fromJson($composerJson, '{}', '[]');
        $report = new VersionsReport($source);

        $output = $report->generate();

        $patchSection = $this->extractSection($output, 'Mises à jour correctives (patch)');
        $minorSection = $this->extractSection($output, 'Mises à jour mineures (minor)');
        $majorSection = $this->extractSection($output, 'Mises à jour majeures (major)');

        $majorLine = '- [ ] vendor/major-update : 7.5.0 → 8.0.0';

        self::assertStringContainsString(
            $majorLine,
            $majorSection,
            'Major update must be in the major section',
        );

        self::assertStringNotContainsString(
            $majorLine,
            $patchSection,
            'Major update must NOT be in the patch section',
        );

        self::assertStringNotContainsString(
            $majorLine,
            $minorSection,
            'Major update must NOT be in the minor section',
        );

        self::assertStringContainsString(
            '### Story : Montée vendor/major-update v8.0.0',
            $output,
            'Major update must generate a story draft',
        );

        self::assertStringContainsString(
            'Version actuelle : 7.5.0',
            $output,
        );

        self::assertStringContainsString(
            'Version cible : 8.0.0',
            $output,
        );

        self::assertStringContainsString(
            'Contrainte bloquante',
            $output,
        );
    }

    /**
     * `composer outdated` reports whether an update fits the version constraint, not its semver type:
     * a patch inside the constraint is "semver-safe-update", like a minor one (issue #136).
     */
    public function testComposerUpdatesAreClassifiedByVersionNotByLatestStatus(): void
    {
        $output = $this->composerReport();

        self::assertStringContainsString('- [ ] vendor/patch-update : 7.1.0 → 7.1.3', $this->extractSection($output, 'Mises à jour correctives (patch)'));
        self::assertStringContainsString('- [ ] vendor/prefixed-patch-update : v8.1.9 → v8.1.10', $this->extractSection($output, 'Mises à jour correctives (patch)'));
        self::assertStringNotContainsString('vendor/patch-update', $this->extractSection($output, 'Mises à jour mineures (minor)'));
    }

    /** Before 1.0, a minor bump may break the API: semver treats it as a major one. */
    public function testComposerMinorBumpBeforeOneIsMajor(): void
    {
        $output = $this->composerReport();

        self::assertStringContainsString('- [ ] vendor/zero-minor-update : v0.2.0 → v0.3.0', $this->extractSection($output, 'Mises à jour majeures (major)'));
        self::assertStringContainsString('### Story : Montée vendor/zero-minor-update v0.3.0', $output);
    }

    /** 2027-01-01 belongs to ISO week 53 of 2026: the calendar year would give a week that does not exist. */
    public function testWeekIsTheIsoWeek(): void
    {
        $report = new VersionsReport(new FakeOutdatedSource(), new \DateTimeImmutable('2027-01-01'));

        self::assertStringContainsString('# Veille des versions — semaine 2026-53', $report->generate());
    }

    private function composerReport(): string
    {
        $composerJson = (string) file_get_contents($this->fixturesDir() . '/composer-outdated-sample.json');

        return (new VersionsReport(FakeOutdatedSource::fromJson($composerJson, '{}', '[]')))->generate();
    }

    public function testNpmPatchUpdateIsClassifiedCorrectly(): void
    {
        $npmJson = (string) file_get_contents($this->fixturesDir() . '/npm-outdated-sample.json');
        $source = FakeOutdatedSource::fromJson('{"installed":[]}', $npmJson, '[]');
        $report = new VersionsReport($source);

        $output = $report->generate();

        $npmSection = $this->extractSection($output, '📦 Dépendances npm');
        $patchSection = $this->extractSection($npmSection, 'Mises à jour correctives (patch)');
        $minorSection = $this->extractSection($npmSection, 'Mises à jour mineures (minor)');
        $majorSection = $this->extractSection($npmSection, 'Mises à jour majeures (major)');

        $patchLine = '- [ ] package-patch : 3.2.1 → 3.2.3';

        self::assertStringContainsString(
            $patchLine,
            $patchSection,
            'npm patch must be in patch section',
        );

        self::assertStringNotContainsString(
            $patchLine,
            $minorSection,
            'npm patch must NOT be in minor section',
        );

        self::assertStringNotContainsString(
            $patchLine,
            $majorSection,
            'npm patch must NOT be in major section',
        );
    }

    public function testNpmMinorUpdateIsClassifiedCorrectly(): void
    {
        $npmJson = (string) file_get_contents($this->fixturesDir() . '/npm-outdated-sample.json');
        $source = FakeOutdatedSource::fromJson('{"installed":[]}', $npmJson, '[]');
        $report = new VersionsReport($source);

        $output = $report->generate();

        $npmSection = $this->extractSection($output, '📦 Dépendances npm');
        $patchSection = $this->extractSection($npmSection, 'Mises à jour correctives (patch)');
        $minorSection = $this->extractSection($npmSection, 'Mises à jour mineures (minor)');
        $majorSection = $this->extractSection($npmSection, 'Mises à jour majeures (major)');

        $minorLine = '- [ ] package-minor : 4.1.0 → 4.2.0';

        self::assertStringContainsString(
            $minorLine,
            $minorSection,
            'npm minor must be in minor section',
        );

        self::assertStringNotContainsString(
            $minorLine,
            $patchSection,
            'npm minor must NOT be in patch section',
        );

        self::assertStringNotContainsString(
            $minorLine,
            $majorSection,
            'npm minor must NOT be in major section',
        );
    }

    public function testNpmMajorUpdateIsClassifiedCorrectly(): void
    {
        $npmJson = (string) file_get_contents($this->fixturesDir() . '/npm-outdated-sample.json');
        $source = FakeOutdatedSource::fromJson('{"installed":[]}', $npmJson, '[]');
        $report = new VersionsReport($source);

        $output = $report->generate();

        $npmSection = $this->extractSection($output, '📦 Dépendances npm');
        $patchSection = $this->extractSection($npmSection, 'Mises à jour correctives (patch)');
        $minorSection = $this->extractSection($npmSection, 'Mises à jour mineures (minor)');
        $majorSection = $this->extractSection($npmSection, 'Mises à jour majeures (major)');

        $majorLine = '- [ ] package-major : 5.0.0 → 6.0.0';

        self::assertStringContainsString(
            $majorLine,
            $majorSection,
            'npm major must be in major section',
        );

        self::assertStringNotContainsString(
            $majorLine,
            $patchSection,
            'npm major must NOT be in patch section',
        );

        self::assertStringNotContainsString(
            $majorLine,
            $minorSection,
            'npm major must NOT be in minor section',
        );
    }

    public function testDependabotPRsAreListed(): void
    {
        $ghJson = (string) file_get_contents($this->fixturesDir() . '/gh-pr-list-sample.json');
        $source = FakeOutdatedSource::fromJson('{"installed":[]}', '{}', $ghJson);
        $report = new VersionsReport($source);

        $output = $report->generate();

        self::assertStringContainsString(
            '- #123 : chore(deps): Bump vendor/package from 1.0 to 1.1',
            $output,
            'Dependabot PR #123 must be listed',
        );

        self::assertStringNotContainsString(
            '#124',
            $output,
            'PR #124 is not from Dependabot, it must not be listed',
        );
    }

    public function testUpToDatePackagesAreNotListed(): void
    {
        $composerJson = (string) file_get_contents($this->fixturesDir() . '/composer-outdated-sample.json');
        $source = FakeOutdatedSource::fromJson($composerJson, '{}', '[]');
        $report = new VersionsReport($source);

        $output = $report->generate();

        self::assertStringNotContainsString(
            'vendor/up-to-date',
            $output,
            'Up-to-date packages must not be listed in outdated sections',
        );
    }

    public function testEmptyDataGeneratesValidReport(): void
    {
        $source = new FakeOutdatedSource();
        $report = new VersionsReport($source);

        $output = $report->generate();

        self::assertStringContainsString(
            '# Veille des versions — semaine',
            $output,
        );

        self::assertStringContainsString(
            'Aucune mise à jour corrective',
            $output,
        );

        self::assertStringContainsString(
            'Aucune PR Dependabot ouverte',
            $output,
        );
    }

    public function testThePluginsSectionClosesTheReport(): void
    {
        $plugins = new class() implements PluginRepositoriesSource {
            public function statuses(): array
            {
                return [new PluginRepositoryStatus('sylius-gpsr-plugin', false, [])];
            }
        };

        $output = (new VersionsReport(new FakeOutdatedSource(), plugins: $plugins))->generate();

        self::assertStringContainsString('## 🧩 Plugins', $output);
        self::assertStringContainsString('- [ ] sylius-gpsr-plugin : https://github.com/thibmonier/sylius-gpsr-plugin/actions?query=branch%3Amain', $output);
        self::assertGreaterThan(strpos($output, '## 📝 Brouillons'), strpos($output, '## 🧩 Plugins'));
    }

    public function testTheImageFixesSectionFollowsTheDockerOne(): void
    {
        $output = (new VersionsReport(new FakeOutdatedSource(), imageFixes: new FakeImageSecurityFixesSource()))->generate();

        self::assertGreaterThan(strpos($output, '## 🐳'), (int) strpos($output, '## 🛡️ Correctifs Debian'));
    }

    public function testWithoutPluginsSourceTheReportHasNoPluginsSection(): void
    {
        self::assertStringNotContainsString('## 🧩 Plugins', (new VersionsReport(new FakeOutdatedSource()))->generate());
    }

    public function testAnIgnoredComposerPackageIsNotListedAsAnUpdate(): void
    {
        $output = $this->reportWithIgnores()->generate();

        self::assertStringNotContainsString(
            '- [ ] vendor/major-update : 7.5.0 → 8.0.0',
            $this->extractSection($output, 'Mises à jour majeures (major)'),
            'Un paquet volontairement exclu ne doit plus apparaître dans les listes de mises à jour',
        );
    }

    public function testAnIgnoredComposerPackageDoesNotGenerateAStoryDraft(): void
    {
        $output = $this->reportWithIgnores()->generate();

        self::assertStringNotContainsString(
            'Montée vendor/major-update',
            $this->extractSection($output, '📝 Brouillons de stories pour montées majeures'),
            'Un paquet exclu ne doit pas regénérer un brouillon de story chaque semaine',
        );
    }

    public function testAnIgnoredPackageIsListedWithItsReasonInItsOwnSubsection(): void
    {
        $output = $this->reportWithIgnores()->generate();

        $section = $this->extractSection($output, 'Mises à jour volontairement ignorées');

        self::assertStringContainsString('vendor/major-update', $section);
        self::assertStringContainsString('la démo reste en 7.x', $section);
        self::assertStringContainsString('US-999', $section);
    }

    public function testAnIgnoredNpmPackageIsExcludedToo(): void
    {
        $output = $this->reportWithIgnores()->generate();

        self::assertStringNotContainsString(
            '- [ ] package-major : 5.0.0 → 6.0.0',
            $this->extractSection($output, 'Mises à jour majeures (major)'),
        );
    }

    public function testWithoutExclusionTheSubsectionSaysSo(): void
    {
        $composerJson = (string) file_get_contents($this->fixturesDir() . '/composer-outdated-sample.json');
        $source = FakeOutdatedSource::fromJson($composerJson, '{}', '[]');

        $output = (new VersionsReport($source))->generate();

        self::assertStringContainsString(
            'Aucune exclusion',
            $this->extractSection($output, 'Mises à jour volontairement ignorées'),
        );
    }

    public function testTheDockerIgnoredListComesFromTheConfiguration(): void
    {
        $output = $this->reportWithIgnores()->generate();

        $section = $this->extractSection($output, 'Images volontairement ignorées');

        self::assertStringContainsString('Node 26', $section);
        self::assertStringNotContainsString(
            'MySQL 9',
            $section,
            'La liste des images ignorées doit venir du fichier de configuration, plus du code',
        );
    }

    public function testTheDockerSectionShowsTheImagesOfTheDeclaringFiles(): void
    {
        $output = (new VersionsReport(new FakeOutdatedSource(), dockerImages: new DeclaredDockerImages($this->fixturesDir() . '/Dockerfile-sample', $this->fixturesDir() . '/ci-workflow-sample.yaml')))->generate();

        self::assertStringContainsString('- dunglas/frankenphp : 1-php8.6-bookworm', $this->extractSection($output, '🐳 Images Docker'));
    }

    public function testAnUnreadableDockerfileIsSaidAndTheOtherSectionsStay(): void
    {
        $output = (new VersionsReport(new FakeOutdatedSource(), dockerImages: new DeclaredDockerImages('/nonexistent/Dockerfile', $this->fixturesDir() . '/ci-workflow-sample.yaml')))->generate();

        self::assertStringContainsString('Images non relevées', $this->extractSection($output, '🐳 Images Docker'));
        self::assertStringContainsString('## 🔄 PR Dependabot ouvertes', $output);
    }

    public function testThePackagistSectionIsPartOfTheReport(): void
    {
        $lags = new class() implements PluginVersionLagSource {
            /** @return list<PluginVersionLag> */
            public function lags(): array
            {
                return [new PluginVersionLag('sylius-health-plugin', 'v0.8.0', 'v0.9.0')];
            }
        };

        self::assertStringContainsString('- [ ] sylius-health-plugin : pages en v0.8.0', $this->extractSection((new VersionsReport(new FakeOutdatedSource(), pluginVersions: $lags))->generate(), '📦 Plugins en retard sur Packagist'));
    }

    public function testThePendingWorkaroundsSectionIsPartOfTheReport(): void
    {
        $upstream = new class() implements UpstreamStatus {
            public function issueState(string $issue): string
            {
                return 'OPEN';
            }

            public function latestStable(string $package): string
            {
                return 'v2.3.5';
            }
        };
        $root = \dirname(__DIR__, 3);
        $output = (new VersionsReport(new FakeOutdatedSource(), workarounds: new WorkaroundsFile($root . '/config/demo/workarounds.json', $root . '/composer.json', $root . '/composer.lock'), upstream: $upstream))->generate();

        // T-TECH-66-04: Sylius 2.3.6 fixed Sylius/Sylius#19442, the real files now hold no workaround and no undocumented conflict
        self::assertStringContainsString('Aucun contournement en attente', $this->extractSection($output, '🩹 Contournements en attente'));
    }

    private function reportWithIgnores(): VersionsReport
    {
        $composerJson = (string) file_get_contents($this->fixturesDir() . '/composer-outdated-sample.json');
        $npmJson = (string) file_get_contents($this->fixturesDir() . '/npm-outdated-sample.json');
        $source = FakeOutdatedSource::fromJson($composerJson, $npmJson, '[]');

        return new VersionsReport(
            $source,
            ignored: IgnoredUpdates::fromFile(
                $this->fixturesDir() . '/version-watch-ignore-sample.json',
                new \DateTimeImmutable('2026-11-22'),
            ),
        );
    }

    /** Extracts text between a section title and the next section. */
    private function extractSection(string $output, string $title): string
    {
        // Find the section and capture its level (## or ###)
        $findPattern = '/(##+) ' . preg_quote($title, '/') . '/';
        if (!preg_match($findPattern, $output, $findMatches, \PREG_OFFSET_CAPTURE)) {
            return '';
        }

        $level = \strlen($findMatches[1][0]);
        $startPos = $findMatches[0][1] + \strlen($findMatches[0][0]);

        // Extract until next heading of same or higher level (fewer #)
        $endPattern = '/\n#{1,' . $level . '} /';
        if (preg_match($endPattern, $output, $endMatches, \PREG_OFFSET_CAPTURE, $startPos)) {
            $endPos = $endMatches[0][1];

            return substr($output, $startPos, $endPos - $startPos);
        }

        return substr($output, $startPos);
    }
}
