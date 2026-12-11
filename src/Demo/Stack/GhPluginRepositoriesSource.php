<?php

declare(strict_types=1);

namespace App\Demo\Stack;

/**
 * Reads the plugin repositories with the GitHub CLI: open Dependabot pull requests with their checks,
 * and the check runs of the default branch. The repositories are public, so the workflow token is enough.
 */
final readonly class GhPluginRepositoriesSource implements PluginRepositoriesSource
{
    private const array RED = ['FAILURE', 'TIMED_OUT', 'ERROR', 'ACTION_REQUIRED', 'STARTUP_FAILURE'];

    /** @var \Closure(list<string>): ?string */
    private \Closure $run;

    /**
     * @param list<string>                         $repositories
     * @param \Closure(list<string>): ?string|null $run         runs a command, returns its standard output or null on failure
     */
    public function __construct(
        private string $owner,
        private array $repositories,
        ?\Closure $run = null,
    ) {
        $this->run = $run ?? self::shell(...);
    }

    public function statuses(): array
    {
        return array_map(function (string $repository): PluginRepositoryStatus {
            $runs = $this->ciCheckRuns($repository);
            $green = null === $runs || [] === $runs ? null : [] === array_filter($runs, self::isRed(...));

            return new PluginRepositoryStatus(
                $repository,
                $green,
                $this->pullRequests($repository),
                false === $green ? $this->failure($repository, array_values(array_filter($runs, self::isRed(...)))) : null,
            );
        }, $this->repositories);
    }

    /** @return list<array<mixed>>|null the CI check runs of the head of main, null when unreadable */
    private function ciCheckRuns(string $repository): ?array
    {
        $runs = $this->json(['gh', 'api', "repos/{$this->owner}/$repository/commits/main/check-runs?per_page=100"]);
        if (null === $runs) {
            return null;
        }
        $ci = array_filter(\is_array($runs['check_runs'] ?? null) ? $runs['check_runs'] : [], self::isCi(...));

        return array_values(array_map(static fn (mixed $run): array => \is_array($run) ? $run : [], $ci));
    }

    /** @param array<mixed> $run */
    private static function isRed(array $run): bool
    {
        return \in_array(strtoupper(\is_string($run['conclusion'] ?? null) ? $run['conclusion'] : ''), self::RED, true);
    }

    /** @param list<array<mixed>> $redRuns */
    private function failure(string $repository, array $redRuns): MainFailure
    {
        $steps = [];
        $workflow = null;
        foreach ($redRuns as $run) {
            $job = \is_int($run['id'] ?? null) ? $this->json(['gh', 'api', "repos/{$this->owner}/$repository/actions/jobs/{$run['id']}"]) : null;
            $name = \is_string($run['name'] ?? null) ? $run['name'] : '?';
            $failed = null === $job ? [] : self::failedSteps($job);
            array_push($steps, ...([] === $failed ? [$name] : array_map(static fn (string $step): string => "$step ($name)", $failed)));
            $workflow ??= \is_string($job['workflow_name'] ?? null) ? $job['workflow_name'] : null;
        }
        [$since, $bound] = null === $workflow ? [null, false] : $this->firstRedRun($repository, $workflow);

        return new MainFailure(array_values(array_unique($steps)), $since, $bound);
    }

    /**
     * @param array<mixed> $job
     *
     * @return list<string>
     */
    private static function failedSteps(array $job): array
    {
        $names = [];
        foreach (\is_array($job['steps'] ?? null) ? $job['steps'] : [] as $step) {
            if (\is_array($step) && \is_string($step['name'] ?? null) && self::isRed($step)) {
                $names[] = $step['name'];
            }
        }

        return $names;
    }

    /**
     * Walks the runs of the failed workflow on main, newest first, back to the last green one. Runs in progress,
     * cancelled or skipped say nothing about the streak.
     *
     * @return array{?string, bool} Y-m-d of the oldest red run of the streak, and whether every run read was red
     */
    private function firstRedRun(string $repository, string $workflow): array
    {
        $data = $this->json(['gh', 'api', "repos/{$this->owner}/$repository/actions/runs?branch=main&per_page=50"]);
        if (null === $data) {
            return [null, false];
        }
        $since = null;
        foreach (\is_array($data['workflow_runs'] ?? null) ? $data['workflow_runs'] : [] as $run) {
            if (!\is_array($run) || $workflow !== ($run['name'] ?? null) || 'completed' !== ($run['status'] ?? null)) {
                continue;
            }
            if ('success' === ($run['conclusion'] ?? null)) {
                return [$since, false];
            }
            if (self::isRed($run) && \is_string($run['created_at'] ?? null)) {
                $since = substr($run['created_at'], 0, 10);
            }
        }

        return [$since, null !== $since];
    }

    /**
     * Dependabot reports its own update jobs as check runs on the head of main: they say nothing about the CI. GitHub
     * files them under a dependabot app, or, for the "Dependabot" job of the Dependabot Updates workflow, under the
     * github-actions app (seen on sylius-gpsr-plugin in week 48).
     */
    private static function isCi(mixed $run): bool
    {
        if (!\is_array($run)) {
            return true;
        }
        $app = \is_array($run['app'] ?? null) ? ($run['app']['slug'] ?? null) : null;

        return 'dependabot' !== $app && !('github-actions' === $app && 'Dependabot' === ($run['name'] ?? null));
    }

    /** @return list<DependabotPullRequest> */
    private function pullRequests(string $repository): array
    {
        $prs = $this->json(['gh', 'pr', 'list', '-R', "{$this->owner}/$repository", '--author', 'app/dependabot', '--state', 'open', '--json', 'number,title,statusCheckRollup']) ?? [];
        $result = [];
        foreach ($prs as $pr) {
            if (\is_array($pr) && \is_int($pr['number'] ?? null) && \is_string($pr['title'] ?? null)) {
                $result[] = new DependabotPullRequest($pr['number'], $pr['title'], self::checks(\is_array($pr['statusCheckRollup'] ?? null) ? $pr['statusCheckRollup'] : []));
            }
        }

        return $result;
    }

    /**
     * Check runs carry status + conclusion, commit statuses carry a state.
     *
     * @param array<mixed> $rollup
     *
     * @return DependabotPullRequest::CHECKS_*
     */
    private static function checks(array $rollup): string
    {
        $pending = [] === $rollup;
        foreach ($rollup as $check) {
            $check = \is_array($check) ? $check : [];
            $outcome = $check['conclusion'] ?? $check['state'] ?? '';
            $outcome = \is_string($outcome) ? strtoupper($outcome) : '';
            if (\in_array($outcome, self::RED, true)) {
                return DependabotPullRequest::CHECKS_FAILURE;
            }
            $pending = $pending || 'PENDING' === $outcome || ('' === $outcome && 'COMPLETED' !== ($check['status'] ?? null));
        }

        return $pending ? DependabotPullRequest::CHECKS_PENDING : DependabotPullRequest::CHECKS_SUCCESS;
    }

    /**
     * @param list<string> $command
     *
     * @return array<mixed>|null
     */
    private function json(array $command): ?array
    {
        $output = ($this->run)($command);
        $data = null === $output ? null : json_decode($output, true);

        return \is_array($data) ? $data : null;
    }

    /** @param list<string> $command */
    private static function shell(array $command): ?string
    {
        $process = proc_open($command, [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes);
        if (!\is_resource($process)) {
            return null;
        }
        $output = (string) stream_get_contents($pipes[1]);
        stream_get_contents($pipes[2]);

        return 0 === proc_close($process) ? $output : null;
    }
}
