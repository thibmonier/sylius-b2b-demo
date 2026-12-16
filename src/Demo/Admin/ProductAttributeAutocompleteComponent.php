<?php

declare(strict_types=1);

namespace App\Demo\Admin;

use Sylius\Bundle\AdminBundle\Twig\Component\Product\ProductAttributeAutocompleteComponent as SyliusProductAttributeAutocompleteComponent;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\UX\Autocomplete\Checksum\ChecksumCalculator;
use Symfony\UX\TwigComponent\Attribute\ExposeInTemplate;

/**
 * symfony/ux-autocomplete 3.9.1 (CVE-2026-152707) signs the extra options with the path of the endpoint that receives
 * them; Sylius 2.3.4 still calls calculateForArray() without it, which breaks the product edit page.
 *
 * shortcut: copy of the Sylius method with the path added; remove this class and its service in config/services.yaml
 * once a Sylius release passes the path itself.
 */
final class ProductAttributeAutocompleteComponent extends SyliusProductAttributeAutocompleteComponent
{
    private const AUTOCOMPLETE_ROUTE = 'sylius_admin_entity_autocomplete';

    private const ATTRIBUTE_ALIAS = 'sylius_admin_product_attribute';

    public function __construct(
        ChecksumCalculator $checksumCalculator,
        private readonly UrlGeneratorInterface $urlGenerator,
    ) {
        parent::__construct($checksumCalculator);
    }

    #[ExposeInTemplate(name: 'extra_options')]
    public function getExtraOptions(): string
    {
        $options = ['attributeCodes' => $this->excludedAttributeCodes];
        // Same path as the one the AutocompleteController checks: base URL and path info, decoded, without query.
        $path = rawurldecode($this->urlGenerator->generate(self::AUTOCOMPLETE_ROUTE, ['alias' => self::ATTRIBUTE_ALIAS]));
        $options['@checksum'] = $this->checksumCalculator->calculateForArray($options, $path);

        return base64_encode(json_encode($options, \JSON_THROW_ON_ERROR));
    }
}
