<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\ProductOfferServicePoint\Communication\Plugin\ServicePoint;

use Codeception\Test\Unit;
use Spryker\Zed\ProductOfferServicePoint\Communication\Plugin\ServicePoint\ProductOfferServicePointViewSectionPlugin;
use Spryker\Zed\ServicePoint\Dependency\Plugin\ServicePointViewSectionPluginInterface;
use SprykerTest\Zed\ProductOfferServicePoint\ProductOfferServicePointCommunicationTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group ProductOfferServicePoint
 * @group Communication
 * @group Plugin
 * @group ServicePoint
 * @group ProductOfferServicePointViewSectionPluginTest
 * Add your own group annotations below this line
 */
class ProductOfferServicePointViewSectionPluginTest extends Unit
{
    protected const string EXPECTED_TEMPLATE = '@ProductOfferServicePoint/_partials/service-point-product-offers.twig';

    protected const string EXPECTED_DATA_KEY = 'servicePointProductOfferTable';

    protected ProductOfferServicePointCommunicationTester $tester;

    public function testPluginImplementsServicePointViewSectionPluginInterface(): void
    {
        // Arrange
        $plugin = new ProductOfferServicePointViewSectionPlugin();

        // Assert
        $this->assertInstanceOf(ServicePointViewSectionPluginInterface::class, $plugin);
    }

    public function testGetTemplateReturnsConnectedOffersSectionTemplate(): void
    {
        // Arrange
        $plugin = new ProductOfferServicePointViewSectionPlugin();

        // Act
        $template = $plugin->getTemplate();

        // Assert
        $this->assertSame(static::EXPECTED_TEMPLATE, $template);
    }

    public function testSectionTemplateConsumesTheDataKeyProvidedByPlugin(): void
    {
        // Arrange
        $templatePath = (new ProductOfferServicePointViewSectionPlugin())->getTemplate();
        $templateFilePath = $this->resolveTemplateFilePath($templatePath);

        // Act
        $templateContent = file_get_contents($templateFilePath);

        // Assert
        $this->assertNotFalse($templateContent);
        $this->assertStringContainsString(static::EXPECTED_DATA_KEY, $templateContent);
    }

    protected function resolveTemplateFilePath(string $templatePath): string
    {
        $relativePath = str_replace(
            '@ProductOfferServicePoint/',
            '',
            $templatePath,
        );

        return sprintf(
            '%s/src/Spryker/Zed/ProductOfferServicePoint/Presentation/%s',
            dirname(__DIR__, 7),
            $relativePath,
        );
    }
}
