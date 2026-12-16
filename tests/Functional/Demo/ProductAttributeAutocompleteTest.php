<?php

declare(strict_types=1);

namespace App\Tests\Functional\Demo;

/**
 * symfony/ux-autocomplete 3.9.1 (CVE-2026-152707) signs the extra options with the path of the autocomplete endpoint.
 * Sylius 2.3.4 still signs them without the path: the product edit page fails (500), and the autocomplete would refuse
 * the options as tampered (400). The demo signs them with the endpoint path until Sylius does.
 */
final class ProductAttributeAutocompleteTest extends DemoAdminWebTestCase
{
    private const URL_ATTRIBUTE = 'data-sylius--admin-bundle--product-attribute-autocomplete-url-value';

    public function testTheAttributeAutocompleteOfTheProductEditPageAnswers(): void
    {
        $client = $this->sophieClient('en_US');
        $productId = $this->intValue('SELECT id FROM sylius_product WHERE code = ?', ['OUTI-001']);

        $crawler = $client->request('GET', '/admin/products/' . $productId . '/edit');
        self::assertResponseIsSuccessful('The product edit page renders the attribute autocomplete.');

        $input = $crawler->filter('[' . self::URL_ATTRIBUTE . ']');
        self::assertCount(1, $input, 'The attribute autocomplete is on the page.');
        $url = (string) $input->attr(self::URL_ATTRIBUTE);
        self::assertStringContainsString('extra_options=', $url);

        $client->request('GET', $url);

        self::assertResponseIsSuccessful('The signed extra options are accepted (not "tampered with").');
        $results = json_decode((string) $client->getResponse()->getContent(), true, flags: \JSON_THROW_ON_ERROR);
        self::assertIsArray($results);
        self::assertArrayHasKey('results', $results);
    }
}
