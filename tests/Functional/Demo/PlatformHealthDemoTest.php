<?php

declare(strict_types=1);

namespace App\Tests\Functional\Demo;

use App\Demo\Account\DemoAccountCatalog;
use App\Demo\Admin\DemoAdminRole;
use App\Demo\DataFixtures\DemoAdminRoleFixture;
use App\Tests\Support\IsolatesSharedAccounts;
use Doctrine\DBAL\Connection;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Mapping\ClassMetadata;
use Sylius\Component\Core\Model\AdminUserInterface;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Component\DomCrawler\Crawler;

/**
 * US-292 (T-292-04): the platform health page of the plugin in the demo. The demo sets `access.role` to
 * ROLE_PLATFORM_HEALTH_VIEW and the demo_admin_role fixture grants it to the public back-office accounts, at every load.
 * Run against a database loaded with the `demo` suite; the writes of a test are rolled back.
 */
final class PlatformHealthDemoTest extends DemoAdminWebTestCase
{
    use IsolatesSharedAccounts;

    private const URL = '/admin/platform-health';

    private const ROLE = 'ROLE_PLATFORM_HEALTH_VIEW';

    private const RECORD_COMMAND = 'tmonier:health:record';

    private const RECORD_TABLE = 'tmonier_platform_health_record';

    private bool $recorded = false;

    /**
     * The probes of the plugin (v0.9) by category, all measured on the demo, the two of the demo itself (US-321),
     * those the B2B plugins register when the health plugin is installed (US-304, T-TECH-60-04; US-305), the shop
     * and catalog probes of v0.8 (US-300, US-301) and the order flow probes of v0.9 (US-302).
     */
    private const PROBES = [
        'environment' => [
            'environment.php_version',
            'environment.symfony_version',
            'environment.sylius_version',
            'environment.php_extensions',
            'environment.opcache',
            'environment.app_debug',
            'environment.cache_pool',
            'environment.writable_dirs',
            // US-321: the two checks of the demo that /healthz used to run itself.
            'demo.configuration',
            'demo.reset',
        ],
        'data' => [
            'data.connection',
            'data.pending_migrations',
            'data.schema_drift',
            'data.table_growth',
            'data.messenger_pending',
            'data.messenger_oldest',
            'data.messenger_failed',
        ],
        'scheduled_tasks' => ['scheduled_tasks.heartbeat'],
        'plugins' => [
            'webhook_outbox.backlog',
            'webhook_outbox.dead_deliveries',
            'purchase_approval.overdue',
            'purchase_approval.closed_orders',
            'trade_credit.stale_reservations',
            // US-305: facturx v1.3, einvoice-transmission v0.3, company-verification v0.2, b2b-mcp v2.1, punchout-cxml v1.4.
            'facturx.seller_settings',
            'einvoice.transmitter',
            'company_verification.unverified_backlog',
            'mcp.tool_errors',
            'punchout.refused_requests',
        ],
        'shop' => [
            // US-300: shop configuration.
            'shop.payment_methods',
            'shop.shipping_methods',
            'shop.locales',
            'shop.currencies',
            'shop.tax_zone',
            'shop.tax_rates',
            // US-301: catalog.
            'shop.products_without_price',
            'shop.products_without_image',
            'shop.products_out_of_stock',
            // US-302: order flow.
            'shop.orders_unshipped',
            'shop.orders_unpaid',
            'shop.payments_failed',
            'shop.carts_abandoned',
        ],
    ];

    private const PROBE_COUNT = 41;

    protected function tearDown(): void
    {
        if ($this->recorded) {
            $this->db()->executeStatement('DELETE FROM ' . self::RECORD_TABLE);
            $this->recorded = false;
        }

        parent::tearDown();
    }

    public function testEveryPublicAdminAccountOfTheCatalogueCarriesTheRoleAfterTheFixturesLoad(): void
    {
        self::bootKernel();
        $catalog = self::getContainer()->get(DemoAccountCatalog::class);
        self::assertInstanceOf(DemoAccountCatalog::class, $catalog);
        self::assertNotSame([], $catalog->adminUsers());

        foreach ($catalog->adminUsers() as $account) {
            self::assertContains(self::ROLE, $this->adminUser($account->email)->getRoles(), $account->email . ' must keep the role after a fixtures load.');
        }
    }

    public function testTheFixtureGrantsTheRoleAgainAfterItWasRemovedAndNeverTwice(): void
    {
        $client = self::createClient();
        $this->isolateSharedAccounts($client);
        $sophie = $this->adminUser(self::SOPHIE);
        $sophie->removeRole(self::ROLE);
        $this->entityManager()->flush();
        self::assertNotContains(self::ROLE, $this->adminUser(self::SOPHIE)->getRoles());

        $fixture = self::getContainer()->get(DemoAdminRoleFixture::class);
        self::assertInstanceOf(DemoAdminRoleFixture::class, $fixture);
        $fixture->load([]);
        $fixture->load([]);

        $roles = $this->adminUser(self::SOPHIE)->getRoles();
        self::assertContains(self::ROLE, $roles);
        self::assertContains(DemoAdminRole::NAME, $roles);
        self::assertCount(\count(array_unique($roles)), $roles, 'The roles of the account must stay a set.');
    }

    public function testSophieSeesThePageAndEveryProbeOnTheRealImage(): void
    {
        $client = $this->sophieClient();
        $page = $client->request('GET', self::URL);

        self::assertResponseIsSuccessful();
        self::assertStringContainsString('Santé de la plateforme', $this->text($page));

        $results = $this->results($client, $page);

        foreach (self::PROBES as $category => $probes) {
            $section = $results->filter('[data-test-health-category="' . $category . '"]');
            self::assertCount(1, $section, $category);
            $identifiers = $section->filter('[data-test-health-check]')->each(static fn (Crawler $row): string => (string) $row->attr('data-test-health-check'));
            self::assertEqualsCanonicalizing($probes, $identifiers, $category);
        }
        self::assertCount(self::PROBE_COUNT, $results->filter('[data-test-health-check]'));
    }

    public function testThePluginMigrationCreatedTheHeartbeatTable(): void
    {
        self::bootKernel();
        $connection = self::getContainer()->get('doctrine.dbal.default_connection');
        self::assertInstanceOf(Connection::class, $connection);

        self::assertTrue($connection->createSchemaManager()->tablesExist(['tmonier_platform_health_heartbeat']));
    }

    public function testThePluginMigrationCreatedTheHistoryTable(): void
    {
        self::bootKernel();

        self::assertTrue($this->db()->createSchemaManager()->tablesExist([self::RECORD_TABLE]));
    }

    public function testTheHistoryCommandOfThePluginIsRegistered(): void
    {
        self::assertTrue((new Application(self::bootKernel()))->has(self::RECORD_COMMAND));
    }

    public function testTheHistoryCommandSucceedsOnTheDemo(): void
    {
        self::assertSame(0, $this->record()->getStatusCode());
    }

    public function testEveryProbeHasItsStripAfterARecord(): void
    {
        self::assertCount(self::PROBE_COUNT, $this->resultsAfterARecord()->filter('[data-test-health-history]'));
    }

    public function testEveryStripShowsThirtyDays(): void
    {
        self::assertCount(self::PROBE_COUNT * 30, $this->resultsAfterARecord()->filter('[data-test-health-history-day]'));
    }

    public function testOnlyTheDayOfTheRecordIsMeasuredInEveryStrip(): void
    {
        $measured = $this->resultsAfterARecord()->filter('[data-test-health-history-day]:not([data-test-health-history-status="none"])');

        self::assertCount(self::PROBE_COUNT, $measured);
    }

    public function testEveryWatchedTableIsATableOfTheDemo(): void
    {
        self::bootKernel();
        $tables = array_map(
            static fn (ClassMetadata $metadata): string => $metadata->getTableName(),
            $this->entityManager()->getMetadataFactory()->getAllMetadata(),
        );

        foreach (['tmonier_audit_log_entry', 'tmonier_webhook_delivery', 'tmonier_punchout_message_log'] as $watched) {
            self::assertContains($watched, $tables);
        }
    }

    public function testTheMenuEntryIsShownToAnAccountWithTheRole(): void
    {
        $page = $this->sophieClient()->request('GET', '/admin/');

        self::assertGreaterThan(0, $page->filter('a[href$="' . self::URL . '"]')->count());
    }

    public function testAnAdministratorWithoutTheRoleGets403OnThePageOnTheComponentAndOnTheRefresh(): void
    {
        $client = $this->sophieClient();
        $page = $client->request('GET', self::URL);
        self::assertResponseIsSuccessful();
        $rendered = $this->postToComponent($client, $page);
        self::assertResponseIsSuccessful();

        $this->isolateSharedAccounts($client);
        $this->adminUser(self::SOPHIE)->removeRole(self::ROLE);
        $this->entityManager()->flush();
        $client->loginUser($this->adminUser(self::SOPHIE), 'admin');

        $client->request('GET', self::URL);
        self::assertResponseStatusCodeSame(403);

        $this->postToComponent($client, $page);
        self::assertResponseStatusCodeSame(403);

        $this->postToComponent($client, $rendered, 'refresh');
        self::assertResponseStatusCodeSame(403);
    }

    public function testThePageAndTheRefreshAreNotRefusedByTheDemoWriteGuard(): void
    {
        $client = $this->sophieClient();
        $page = $client->request('GET', self::URL);
        self::assertResponseIsSuccessful();

        // The deferred render and the refresh are POSTs under the administration prefix: the guard must let them through.
        $rendered = $this->postToComponent($client, $page);
        self::assertResponseIsSuccessful('The deferred render of the component must not be refused by the guard of the demo.');

        $this->postToComponent($client, $rendered, 'refresh');
        self::assertResponseIsSuccessful('The refresh of the component is read-only: the guard of the demo must let it through.');
        self::assertStringContainsString('data-test-health-category="environment"', (string) $client->getResponse()->getContent());
    }

    private function record(): CommandTester
    {
        $application = new Application(self::bootKernel());
        self::assertTrue($application->has(self::RECORD_COMMAND), 'The health plugin must provide ' . self::RECORD_COMMAND . '.');
        $this->recorded = true;
        $tester = new CommandTester($application->find(self::RECORD_COMMAND));
        $tester->execute([]);

        return $tester;
    }

    private function resultsAfterARecord(): Crawler
    {
        $this->record();
        // The client of the next request boots its own kernel; the database keeps what the command wrote.
        self::ensureKernelShutdown();
        $client = $this->sophieClient();

        return $this->results($client, $client->request('GET', self::URL));
    }

    /**
     * The deferred render and the actions of a live component are POSTs on its URL, as the browser sends them. The CSRF
     * token of the actions is carried by the rendered component, not by its deferred placeholder.
     */
    private function postToComponent(KernelBrowser $client, Crawler $from, string $action = ''): Crawler
    {
        $root = $from->filter('[data-controller~="live"]');
        self::assertGreaterThan(0, $root->count(), 'The page must carry the live component.');
        $url = (string) strtok($this->attribute($root, 'data-live-url-value'), '?');
        $props = json_decode($this->attribute($root, 'data-live-props-value'), true, 512, \JSON_THROW_ON_ERROR);

        return $client->request('POST', '' === $action ? $url : $url . '/' . $action, [
            'data' => json_encode(['props' => $props, 'updated' => [], 'args' => []], \JSON_THROW_ON_ERROR),
        ], [], [
            'HTTP_ACCEPT' => 'application/vnd.live-component+html',
            'HTTP_X_CSRF_TOKEN' => $root->attr('data-live-csrf-value') ?? '',
        ]);
    }

    private function results(KernelBrowser $client, Crawler $page): Crawler
    {
        $crawler = $this->postToComponent($client, $page);
        self::assertResponseIsSuccessful();

        return $crawler;
    }

    private function attribute(Crawler $node, string $name): string
    {
        $value = $node->attr($name);
        self::assertIsString($value, $name . ' is missing on the live component.');

        return $value;
    }

    private function adminUser(string $email): AdminUserInterface
    {
        $repository = self::getContainer()->get('sylius.repository.admin_user');
        self::assertInstanceOf(RepositoryInterface::class, $repository);
        $user = $repository->findOneBy(['emailCanonical' => mb_strtolower($email)]);
        self::assertInstanceOf(AdminUserInterface::class, $user);

        return $user;
    }

    private function entityManager(): EntityManagerInterface
    {
        $manager = self::getContainer()->get('doctrine.orm.entity_manager');
        self::assertInstanceOf(EntityManagerInterface::class, $manager);

        return $manager;
    }
}
