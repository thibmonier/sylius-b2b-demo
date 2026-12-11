<?php

declare(strict_types=1);

namespace App\Tests\Unit\Stack;

use App\Demo\Stack\DependabotPullRequest;
use App\Demo\Stack\GhPluginRepositoriesSource;
use PHPUnit\Framework\TestCase;

final class GhPluginRepositoriesSourceTest extends TestCase
{
    public function testAFailedCheckRunMakesTheDefaultBranchRed(): void
    {
        $status = $this->source(checkRuns: ['check_runs' => [['conclusion' => 'success'], ['conclusion' => 'failure']]])->statuses()[0];

        self::assertFalse($status->mainGreen);
    }

    public function testAFailedRunOfDependabotItselfKeepsTheDefaultBranchGreen(): void
    {
        // Dependabot reports its own update jobs as a "Dependabot" check run on the head of main: a failure of that job
        // (on 2026-11-07, a missing updater image on GitHub's side) says nothing about the CI of the repository.
        $status = $this->source(checkRuns: ['check_runs' => [
            ['name' => 'Build', 'conclusion' => 'success'],
            ['name' => 'Dependabot', 'app' => ['slug' => 'dependabot'], 'conclusion' => 'failure'],
        ]])->statuses()[0];

        self::assertTrue($status->mainGreen);
    }

    public function testAFailedDependabotUpdatesJobRunOnGitHubActionsKeepsTheDefaultBranchGreen(): void
    {
        // As GitHub really reports it (sylius-gpsr-plugin, week 48): the "Dependabot" job of the "Dependabot Updates"
        // workflow belongs to the github-actions app, not to a dependabot app; its failure of 2026-11-07 stayed on the
        // head of main and flagged a green branch as red.
        $status = $this->source(checkRuns: ['check_runs' => [
            ['name' => 'Build', 'app' => ['slug' => 'github-actions'], 'conclusion' => 'success'],
            ['name' => 'Dependabot', 'app' => ['slug' => 'github-actions'], 'conclusion' => 'failure'],
        ]])->statuses()[0];

        self::assertTrue($status->mainGreen);
    }

    public function testOnlyDependabotRunsLeaveTheDefaultBranchUnknown(): void
    {
        $status = $this->source(checkRuns: ['check_runs' => [['name' => 'Dependabot', 'app' => ['slug' => 'dependabot'], 'conclusion' => 'success']]])->statuses()[0];

        self::assertNull($status->mainGreen);
    }

    public function testSkippedAndCancelledRunsKeepTheDefaultBranchGreen(): void
    {
        $status = $this->source(checkRuns: ['check_runs' => [['conclusion' => 'success'], ['conclusion' => 'skipped'], ['conclusion' => 'cancelled']]])->statuses()[0];

        self::assertTrue($status->mainGreen);
    }

    public function testAnUnreadableDefaultBranchIsUnknown(): void
    {
        $status = $this->source(checkRuns: null)->statuses()[0];

        self::assertNull($status->mainGreen);
        self::assertSame([], $status->pullRequests);
    }

    public function testThePullRequestChecksAreSummarised(): void
    {
        $prs = $this->source(prs: [
            ['number' => 1, 'title' => 'green', 'statusCheckRollup' => [['status' => 'COMPLETED', 'conclusion' => 'SUCCESS'], ['state' => 'SUCCESS']]],
            ['number' => 2, 'title' => 'red', 'statusCheckRollup' => [['status' => 'COMPLETED', 'conclusion' => 'SUCCESS'], ['status' => 'COMPLETED', 'conclusion' => 'FAILURE']]],
            ['number' => 3, 'title' => 'running', 'statusCheckRollup' => [['status' => 'IN_PROGRESS', 'conclusion' => '']]],
            ['number' => 4, 'title' => 'no check yet', 'statusCheckRollup' => []],
        ])->statuses()[0]->pullRequests;

        self::assertSame(
            [DependabotPullRequest::CHECKS_SUCCESS, DependabotPullRequest::CHECKS_FAILURE, DependabotPullRequest::CHECKS_PENDING, DependabotPullRequest::CHECKS_PENDING],
            array_map(static fn (DependabotPullRequest $pr): string => $pr->checks, $prs),
        );
    }

    public function testItAsksGitHubForTheDependabotPullRequestsOfEachRepository(): void
    {
        $commands = [];
        $source = new GhPluginRepositoriesSource('thibmonier', ['sylius-a-plugin', 'sylius-b-plugin'], static function (array $command) use (&$commands): string {
            $commands[] = implode(' ', $command);

            return '[]';
        });

        self::assertCount(2, $source->statuses());
        self::assertContains('gh pr list -R thibmonier/sylius-b-plugin --author app/dependabot --state open --json number,title,statusCheckRollup', $commands);
        self::assertContains('gh api repos/thibmonier/sylius-a-plugin/commits/main/check-runs?per_page=100', $commands);
    }

    public function testTheFailedStepIsReadFromTheJobOfEachRedCheckRun(): void
    {
        $failure = $this->redSource([
            'actions/jobs/11' => ['name' => 'Sylius ~2.3.0, PHP 8.4', 'workflow_name' => 'Build', 'steps' => [['name' => 'Checkout', 'conclusion' => 'success'], ['name' => 'Run static analysis', 'conclusion' => 'failure']]],
            'actions/jobs/12' => ['name' => 'Sylius ~2.2.0, PHP 8.2', 'workflow_name' => 'Build', 'steps' => [['name' => 'Run Non-unit PHPUnit tests', 'conclusion' => 'failure']]],
        ], [
            ['id' => 10, 'name' => 'Coding standard', 'conclusion' => 'success'],
            ['id' => 11, 'name' => 'Sylius ~2.3.0, PHP 8.4', 'conclusion' => 'failure'],
            ['id' => 12, 'name' => 'Sylius ~2.2.0, PHP 8.2', 'conclusion' => 'failure'],
        ])->statuses()[0]->failure;

        self::assertSame(['Run static analysis (Sylius ~2.3.0, PHP 8.4)', 'Run Non-unit PHPUnit tests (Sylius ~2.2.0, PHP 8.2)'], $failure?->steps);
    }

    public function testARedCheckRunThatIsNotAnActionsJobIsGivenByItsName(): void
    {
        $failure = $this->redSource([], [['id' => 21, 'name' => 'codecov/patch', 'conclusion' => 'failure']])->statuses()[0]->failure;

        self::assertSame(['codecov/patch'], $failure?->steps);
    }

    public function testTheFirstRedRunIsTheOldestOfTheRedStreakOfTheFailedWorkflow(): void
    {
        $failure = $this->redSource($this->buildJob() + ['actions/runs?branch=main&per_page=50' => ['workflow_runs' => [
            ['name' => 'Build', 'status' => 'in_progress', 'conclusion' => null, 'created_at' => '2026-12-11T08:00:00Z'],
            ['name' => 'Build', 'status' => 'completed', 'conclusion' => 'failure', 'created_at' => '2026-12-10T08:00:00Z'],
            ['name' => 'composer in /. - Update #1', 'status' => 'completed', 'conclusion' => 'success', 'created_at' => '2026-12-09T09:00:00Z'],
            ['name' => 'Build', 'status' => 'completed', 'conclusion' => 'cancelled', 'created_at' => '2026-12-09T08:00:00Z'],
            ['name' => 'Build', 'status' => 'completed', 'conclusion' => 'failure', 'created_at' => '2026-12-08T08:00:00Z'],
            ['name' => 'Build', 'status' => 'completed', 'conclusion' => 'success', 'created_at' => '2026-12-07T08:00:00Z'],
            ['name' => 'Build', 'status' => 'completed', 'conclusion' => 'failure', 'created_at' => '2026-12-01T08:00:00Z'],
        ]]])->statuses()[0]->failure;

        self::assertSame('2026-12-08', $failure?->firstRedRun);
        self::assertFalse($failure->olderRunsUnread);
    }

    public function testARedStreakThatFillsTheHistoryReadIsABound(): void
    {
        $failure = $this->redSource($this->buildJob() + ['actions/runs?branch=main&per_page=50' => ['workflow_runs' => [
            ['name' => 'Build', 'status' => 'completed', 'conclusion' => 'failure', 'created_at' => '2026-12-10T08:00:00Z'],
            ['name' => 'Build', 'status' => 'completed', 'conclusion' => 'failure', 'created_at' => '2026-11-02T08:00:00Z'],
        ]]])->statuses()[0]->failure;

        self::assertSame('2026-11-02', $failure?->firstRedRun);
        self::assertTrue($failure->olderRunsUnread);
    }

    public function testAnUnreadableRunHistoryLeavesTheFirstRedRunUnknown(): void
    {
        $failure = $this->redSource($this->buildJob())->statuses()[0]->failure;

        self::assertSame(['Run static analysis (Sylius ~2.3.0, PHP 8.4)'], $failure?->steps);
        self::assertNull($failure->firstRedRun);
    }

    public function testAGreenDefaultBranchReadsNeitherJobsNorRuns(): void
    {
        $commands = [];
        $status = (new GhPluginRepositoriesSource('thibmonier', ['sylius-a-plugin'], static function (array $command) use (&$commands): string {
            $commands[] = implode(' ', $command);

            return str_contains(implode(' ', $command), 'check-runs') ? '{"check_runs":[{"id":11,"name":"Build","conclusion":"success"}]}' : '[]';
        }))->statuses()[0];

        self::assertNull($status->failure);
        self::assertCount(2, $commands);
    }

    /** @return array<string, array<mixed>> */
    private function buildJob(): array
    {
        return ['actions/jobs/11' => ['name' => 'Sylius ~2.3.0, PHP 8.4', 'workflow_name' => 'Build', 'steps' => [['name' => 'Run static analysis', 'conclusion' => 'failure']]]];
    }

    /**
     * A red default branch: the check runs, then each `gh api` path answered from $api (a missing path fails).
     *
     * @param array<string, array<mixed>> $api       answers by path after repos/thibmonier/sylius-a-plugin/
     * @param list<array<mixed>>|null     $checkRuns
     */
    private function redSource(array $api, ?array $checkRuns = null): GhPluginRepositoriesSource
    {
        $api['commits/main/check-runs?per_page=100'] = ['check_runs' => $checkRuns ?? [
            ['id' => 10, 'name' => 'Coding standard', 'conclusion' => 'success'],
            ['id' => 11, 'name' => 'Sylius ~2.3.0, PHP 8.4', 'conclusion' => 'failure'],
        ]];

        return new GhPluginRepositoriesSource('thibmonier', ['sylius-a-plugin'], static function (array $command) use ($api): ?string {
            if ('api' !== $command[1]) {
                return '[]';
            }
            $answer = $api[substr($command[2], \strlen('repos/thibmonier/sylius-a-plugin/'))] ?? null;

            return null === $answer ? null : json_encode($answer, \JSON_THROW_ON_ERROR);
        });
    }

    /**
     * @param array<mixed>|null $checkRuns
     * @param list<array<mixed>> $prs
     */
    private function source(?array $checkRuns = ['check_runs' => []], array $prs = []): GhPluginRepositoriesSource
    {
        return new GhPluginRepositoriesSource('thibmonier', ['sylius-a-plugin'], static fn (array $command): ?string => match ($command[1]) {
            'api' => null === $checkRuns ? null : json_encode($checkRuns, \JSON_THROW_ON_ERROR),
            default => null === $checkRuns ? null : json_encode($prs, \JSON_THROW_ON_ERROR),
        });
    }
}
