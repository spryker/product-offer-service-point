<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\ProductOfferServicePoint\Communication\Table;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\ProductOfferServiceTransfer;
use Generated\Shared\Transfer\ProductOfferTransfer;
use Generated\Shared\Transfer\ServicePointTransfer;
use Generated\Shared\Transfer\ServiceTransfer;
use Orm\Zed\ProductOffer\Persistence\SpyProductOfferQuery;
use Spryker\Zed\ProductOfferServicePoint\Communication\Table\ServicePointProductOfferTable;
use Spryker\Zed\ProductOfferServicePoint\ProductOfferServicePointConfig;
use SprykerTest\Zed\ProductOfferServicePoint\ProductOfferServicePointCommunicationTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group ProductOfferServicePoint
 * @group Communication
 * @group Table
 * @group ServicePointProductOfferTableTest
 * Add your own group annotations below this line
 */
class ServicePointProductOfferTableTest extends Unit
{
    protected const string KEY_DATA = 'data';

    protected const string KEY_RECORDS_TOTAL = 'recordsTotal';

    protected const int CELL_INDEX_OFFER_REFERENCE = 0;

    protected const int CELL_COUNT_WITHOUT_ACTIONS = 5;

    protected const int CELL_COUNT_WITH_ACTIONS = 6;

    public const string OFFER_EDIT_URL = '/self-service-portal/edit-offer';

    public const string OFFER_VIEW_URL = '/product-offer-gui/view';

    protected const int CELL_INDEX_ACTIONS = 5;

    protected ProductOfferServicePointCommunicationTester $tester;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tester->addGuiTableDependencies();
    }

    public function testFetchDataListsAnOfferLinkedViaTwoServicesOfTheSamePointOnlyOnce(): void
    {
        // Arrange
        $servicePointTransfer = $this->tester->haveServicePoint();
        $productOfferTransfer = $this->haveProductOfferConnectedToServicePoint($servicePointTransfer);
        $secondServiceTransfer = $this->haveServiceForServicePoint($servicePointTransfer);

        $this->tester->haveProductOfferService([
            ProductOfferServiceTransfer::ID_PRODUCT_OFFER => $productOfferTransfer->getIdProductOfferOrFail(),
            ProductOfferServiceTransfer::ID_SERVICE => $secondServiceTransfer->getIdServiceOrFail(),
        ]);

        // Act
        $tableData = $this->createTable($servicePointTransfer->getIdServicePointOrFail())->fetchData();

        // Assert
        $this->assertSame(
            [$productOfferTransfer->getProductOfferReferenceOrFail()],
            $this->getOfferReferences($tableData),
            'Expected the offer listed exactly once despite two service links to the same service point.',
        );
        $this->assertSame(
            1,
            $tableData[static::KEY_RECORDS_TOTAL],
            'The reported total must match the deduplicated row count, not the joined row count.',
        );
    }

    public function testFetchDataListsOnlyOffersConnectedToTheGivenServicePoint(): void
    {
        // Arrange
        $servicePointTransfer = $this->tester->haveServicePoint();
        $productOfferTransfer = $this->haveProductOfferConnectedToServicePoint($servicePointTransfer);

        $otherServicePointTransfer = $this->tester->haveServicePoint();
        $otherProductOfferTransfer = $this->haveProductOfferConnectedToServicePoint($otherServicePointTransfer);

        // Act
        $tableData = $this->createTable($servicePointTransfer->getIdServicePointOrFail())->fetchData();

        // Assert
        $offerReferences = $this->getOfferReferences($tableData);

        $this->assertContains($productOfferTransfer->getProductOfferReferenceOrFail(), $offerReferences);
        $this->assertNotContains(
            $otherProductOfferTransfer->getProductOfferReferenceOrFail(),
            $offerReferences,
            'An offer connected to a different service point must not leak into this table.',
        );
    }

    public function testFetchDataOmitsActionsCellWhenNoOfferUrlIsConfigured(): void
    {
        // Arrange
        $servicePointTransfer = $this->tester->haveServicePoint();
        $this->haveProductOfferConnectedToServicePoint($servicePointTransfer);

        // Act
        $tableData = $this->createTable(
            $servicePointTransfer->getIdServicePointOrFail(),
            new ProductOfferServicePointConfig(),
        )->fetchData();

        // Assert
        $this->assertNotEmpty($tableData[static::KEY_DATA]);
        $this->assertCount(
            static::CELL_COUNT_WITHOUT_ACTIONS,
            $tableData[static::KEY_DATA][0],
            'The core config exposes neither offer URL, so rows must carry no Actions cell.',
        );
    }

    public function testFetchDataAddsActionsCellWhenAnOfferEditUrlIsConfigured(): void
    {
        // Arrange
        $servicePointTransfer = $this->tester->haveServicePoint();
        $this->haveProductOfferConnectedToServicePoint($servicePointTransfer);

        // Act
        $tableData = $this->createTable(
            $servicePointTransfer->getIdServicePointOrFail(),
            $this->createConfigWithOfferEditUrl(),
        )->fetchData();

        // Assert
        $this->assertNotEmpty($tableData[static::KEY_DATA]);
        $this->assertCount(
            static::CELL_COUNT_WITH_ACTIONS,
            $tableData[static::KEY_DATA][0],
            'With an edit URL configured every row must carry the extra Actions cell.',
        );
    }

    public function testFetchDataAddsActionsCellWhenOnlyAnOfferViewUrlIsConfigured(): void
    {
        // Arrange
        $servicePointTransfer = $this->tester->haveServicePoint();
        $this->haveProductOfferConnectedToServicePoint($servicePointTransfer);

        // Act
        $tableData = $this->createTable(
            $servicePointTransfer->getIdServicePointOrFail(),
            $this->createConfigWithOfferViewUrl(),
        )->fetchData();

        // Assert
        $this->assertNotEmpty($tableData[static::KEY_DATA]);
        $this->assertCount(
            static::CELL_COUNT_WITH_ACTIONS,
            $tableData[static::KEY_DATA][0],
            'With a view URL configured every row must carry the extra Actions cell.',
        );
        $this->assertSame(
            1,
            substr_count($tableData[static::KEY_DATA][0][static::CELL_INDEX_ACTIONS], ProductOfferServicePointCommunicationTester::RENDERED_MARKUP),
            'Only the view action must be rendered while no edit URL is configured.',
        );
    }

    public function testFetchDataRendersBothActionsWhenOfferViewAndEditUrlsAreConfigured(): void
    {
        // Arrange
        $servicePointTransfer = $this->tester->haveServicePoint();
        $this->haveProductOfferConnectedToServicePoint($servicePointTransfer);

        // Act
        $tableData = $this->createTable(
            $servicePointTransfer->getIdServicePointOrFail(),
            $this->createConfigWithOfferViewAndEditUrls(),
        )->fetchData();

        // Assert
        $this->assertNotEmpty($tableData[static::KEY_DATA]);
        $this->assertSame(
            2,
            substr_count($tableData[static::KEY_DATA][0][static::CELL_INDEX_ACTIONS], ProductOfferServicePointCommunicationTester::RENDERED_MARKUP),
            'Both the view and the edit action must be rendered.',
        );
    }

    /**
     * @param array<string, mixed> $tableData
     *
     * @return array<int, string>
     */
    protected function getOfferReferences(array $tableData): array
    {
        return array_column($tableData[static::KEY_DATA], static::CELL_INDEX_OFFER_REFERENCE);
    }

    protected function createTable(
        int $idServicePoint,
        ?ProductOfferServicePointConfig $productOfferServicePointConfig = null
    ): ServicePointProductOfferTable {
        return new ServicePointProductOfferTable(
            SpyProductOfferQuery::create(),
            $idServicePoint,
            $productOfferServicePointConfig ?? $this->createConfigWithOfferEditUrl(),
        );
    }

    protected function createConfigWithOfferEditUrl(): ProductOfferServicePointConfig
    {
        return new class extends ProductOfferServicePointConfig {
            public function findProductOfferEditUrl(): string
            {
                return ServicePointProductOfferTableTest::OFFER_EDIT_URL;
            }
        };
    }

    protected function createConfigWithOfferViewUrl(): ProductOfferServicePointConfig
    {
        return new class extends ProductOfferServicePointConfig {
            public function findProductOfferViewUrl(): string
            {
                return ServicePointProductOfferTableTest::OFFER_VIEW_URL;
            }
        };
    }

    protected function createConfigWithOfferViewAndEditUrls(): ProductOfferServicePointConfig
    {
        return new class extends ProductOfferServicePointConfig {
            public function findProductOfferViewUrl(): string
            {
                return ServicePointProductOfferTableTest::OFFER_VIEW_URL;
            }

            public function findProductOfferEditUrl(): string
            {
                return ServicePointProductOfferTableTest::OFFER_EDIT_URL;
            }
        };
    }

    protected function haveServiceForServicePoint(ServicePointTransfer $servicePointTransfer): ServiceTransfer
    {
        return $this->tester->haveService([
            ServiceTransfer::SERVICE_POINT => [
                ServicePointTransfer::ID_SERVICE_POINT => $servicePointTransfer->getIdServicePointOrFail(),
            ],
        ]);
    }

    protected function haveProductOfferConnectedToServicePoint(
        ServicePointTransfer $servicePointTransfer
    ): ProductOfferTransfer {
        $productConcreteTransfer = $this->tester->haveProduct();
        $productOfferTransfer = $this->tester->haveProductOffer([
            ProductOfferTransfer::CONCRETE_SKU => $productConcreteTransfer->getSkuOrFail(),
            ProductOfferTransfer::ID_PRODUCT_CONCRETE => $productConcreteTransfer->getIdProductConcreteOrFail(),
        ]);

        $serviceTransfer = $this->haveServiceForServicePoint($servicePointTransfer);

        $this->tester->haveProductOfferService([
            ProductOfferServiceTransfer::ID_PRODUCT_OFFER => $productOfferTransfer->getIdProductOfferOrFail(),
            ProductOfferServiceTransfer::ID_SERVICE => $serviceTransfer->getIdServiceOrFail(),
        ]);

        return $productOfferTransfer;
    }
}
