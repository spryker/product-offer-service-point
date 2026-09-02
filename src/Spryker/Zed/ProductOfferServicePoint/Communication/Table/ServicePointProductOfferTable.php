<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductOfferServicePoint\Communication\Table;

use Orm\Zed\ProductOffer\Persistence\Map\SpyProductOfferTableMap;
use Orm\Zed\ProductOffer\Persistence\SpyProductOfferQuery;
use Orm\Zed\ProductOffer\Persistence\SpyProductOfferStoreQuery;
use Spryker\Service\UtilText\Model\Url\Url;
use Spryker\Shared\ProductOffer\ProductOfferConfig;
use Spryker\Zed\Gui\Communication\Table\AbstractTable;
use Spryker\Zed\Gui\Communication\Table\TableConfiguration;
use Spryker\Zed\ProductOfferServicePoint\ProductOfferServicePointConfig;

class ServicePointProductOfferTable extends AbstractTable
{
    protected const string COL_STORES = 'stores';

    protected const string COL_ACTIONS = 'actions';

    protected const string VALUE_COL_ACTIONS = 'Actions';

    protected const string BUTTON_LABEL_EDIT = 'Edit';

    protected const string BUTTON_LABEL_VIEW = 'View';

    protected const string VALUE_COL_PRODUCT_OFFER_REFERENCE = 'Offer Reference';

    protected const string VALUE_COL_CONCRETE_SKU = 'SKU';

    protected const string VALUE_COL_STORES = 'Stores';

    protected const string VALUE_COL_APPROVAL_STATUS = 'Approval Status';

    protected const string VALUE_COL_IS_ACTIVE = 'Status';

    protected const string VALUE_STATUS_ACTIVE = 'Active';

    protected const string VALUE_STATUS_INACTIVE = 'Inactive';

    /**
     * @uses \Spryker\Zed\ProductOfferGui\Communication\Table\ProductOfferTable::getActiveLabel()
     */
    protected const string CLASS_LABEL_STATUS_ACTIVE = 'label-primary';

    protected const string CLASS_LABEL_STATUS_INACTIVE = 'label-danger';

    protected const string CLASS_LABEL_STORE = 'label-info';

    protected const string CLASS_LABEL_APPROVAL_STATUS_DEFAULT = 'label-default';

    /**
     * @uses \Spryker\Zed\ProductOfferGui\Communication\Table\ProductOfferTable::APPROVAL_STATUS_CLASS_LABEL_MAPPING
     *
     * @var array<string, string>
     */
    protected const array CLASS_LABEL_MAP_APPROVAL_STATUS = [
        ProductOfferConfig::STATUS_APPROVED => 'label-success',
        ProductOfferConfig::STATUS_WAITING_FOR_APPROVAL => 'label-warning',
        ProductOfferConfig::STATUS_DENIED => 'label-danger',
    ];

    protected const string IDENTIFIER = 'service-point-product-offer-table';

    /**
     * @uses \Spryker\Zed\ProductOfferServicePoint\Communication\Controller\ServicePointProductOfferController::tableAction()
     */
    protected const string URL_TABLE = 'table';

    /**
     * @uses \Spryker\Zed\ProductOfferServicePoint\Communication\Controller\ServicePointProductOfferController
     */
    protected const string BASE_URL = '/product-offer-service-point/service-point-product-offer';

    /**
     * @uses \Spryker\Zed\ServicePoint\Communication\Controller\ViewController::PARAM_ID_SERVICE_POINT
     */
    protected const string PARAM_ID_SERVICE_POINT = 'id-service-point';

    protected ?string $productOfferEditUrl;

    protected string $productOfferEditUrlIdParameterName;

    protected ?string $productOfferViewUrl;

    protected string $productOfferViewUrlIdParameterName;

    public function __construct(
        protected SpyProductOfferQuery $productOfferQuery,
        protected int $idServicePoint,
        ProductOfferServicePointConfig $productOfferServicePointConfig
    ) {
        $this->baseUrl = static::BASE_URL;

        $this->productOfferEditUrl = $productOfferServicePointConfig->findProductOfferEditUrl();
        $this->productOfferEditUrlIdParameterName = $productOfferServicePointConfig
            ->getProductOfferEditUrlIdParameterName();

        $this->productOfferViewUrl = $productOfferServicePointConfig->findProductOfferViewUrl();
        $this->productOfferViewUrlIdParameterName = $productOfferServicePointConfig
            ->getProductOfferViewUrlIdParameterName();
    }

    protected function configure(TableConfiguration $config): TableConfiguration
    {
        $header = [
            SpyProductOfferTableMap::COL_PRODUCT_OFFER_REFERENCE => static::VALUE_COL_PRODUCT_OFFER_REFERENCE,
            SpyProductOfferTableMap::COL_CONCRETE_SKU => static::VALUE_COL_CONCRETE_SKU,
            static::COL_STORES => static::VALUE_COL_STORES,
            SpyProductOfferTableMap::COL_APPROVAL_STATUS => static::VALUE_COL_APPROVAL_STATUS,
            SpyProductOfferTableMap::COL_IS_ACTIVE => static::VALUE_COL_IS_ACTIVE,
        ];

        $rawColumns = [
            static::COL_STORES,
            SpyProductOfferTableMap::COL_APPROVAL_STATUS,
            SpyProductOfferTableMap::COL_IS_ACTIVE,
        ];

        if ($this->hasActions()) {
            $header[static::COL_ACTIONS] = static::VALUE_COL_ACTIONS;
            $rawColumns[] = static::COL_ACTIONS;
        }

        $config->setHeader($header);
        $config->setRawColumns($rawColumns);

        $config->setSortable([
            SpyProductOfferTableMap::COL_PRODUCT_OFFER_REFERENCE,
            SpyProductOfferTableMap::COL_CONCRETE_SKU,
            SpyProductOfferTableMap::COL_APPROVAL_STATUS,
            SpyProductOfferTableMap::COL_IS_ACTIVE,
        ]);

        $config->setSearchable([
            SpyProductOfferTableMap::COL_PRODUCT_OFFER_REFERENCE,
            SpyProductOfferTableMap::COL_CONCRETE_SKU,
        ]);

        $config->setDefaultSortField(
            SpyProductOfferTableMap::COL_PRODUCT_OFFER_REFERENCE,
            TableConfiguration::SORT_ASC,
        );

        $config->setUrl(Url::generate(static::URL_TABLE, [
            static::PARAM_ID_SERVICE_POINT => $this->idServicePoint,
        ])->build());

        $this->setTableIdentifier(static::IDENTIFIER);

        return $config;
    }

    /**
     * @return array<array<string, mixed>>
     */
    protected function prepareData(TableConfiguration $config): array
    {
        $queryResults = $this->runQuery($this->prepareQuery(), $config);

        $productOfferIds = [];
        foreach ($queryResults as $item) {
            $productOfferIds[] = (int)$item[SpyProductOfferTableMap::COL_ID_PRODUCT_OFFER];
        }

        $storeNamesGroupedByIdProductOffer = $this->getStoreNamesGroupedByIdProductOffer($productOfferIds);

        $results = [];
        foreach ($queryResults as $item) {
            $idProductOffer = $item[SpyProductOfferTableMap::COL_ID_PRODUCT_OFFER];
            $results[] = $this->formatRow($item, $storeNamesGroupedByIdProductOffer[$idProductOffer] ?? []);
        }

        return $results;
    }

    /**
     * @param list<int> $productOfferIds
     *
     * @return array<int, list<string>>
     */
    protected function getStoreNamesGroupedByIdProductOffer(array $productOfferIds): array
    {
        if (!$productOfferIds) {
            return [];
        }

        $productOfferStoreEntities = SpyProductOfferStoreQuery::create()
            ->filterByFkProductOffer_In($productOfferIds)
            ->joinWithSpyStore()
            ->find();

        $storeNames = [];
        foreach ($productOfferStoreEntities as $productOfferStoreEntity) {
            $storeNames[$productOfferStoreEntity->getFkProductOffer()][] = $productOfferStoreEntity
                ->getSpyStore()
                ->getName();
        }

        return $storeNames;
    }

    /**
     * @return \Orm\Zed\ProductOffer\Persistence\SpyProductOfferQuery<mixed>
     */
    protected function prepareQuery(): SpyProductOfferQuery
    {
        $this->productOfferQuery
            ->useProductOfferServiceQuery()
                ->useServiceQuery()
                    ->filterByFkServicePoint($this->idServicePoint)
                ->endUse()
            ->endUse();

        $this->productOfferQuery->groupByIdProductOffer();

        return $this->productOfferQuery;
    }

    /**
     * @param array<string, mixed> $item
     * @param list<string> $storeNames
     *
     * @return array<string, mixed>
     */
    protected function formatRow(array $item, array $storeNames): array
    {
        $rowData = [
            SpyProductOfferTableMap::COL_PRODUCT_OFFER_REFERENCE => $item[SpyProductOfferTableMap::COL_PRODUCT_OFFER_REFERENCE],
            SpyProductOfferTableMap::COL_CONCRETE_SKU => $item[SpyProductOfferTableMap::COL_CONCRETE_SKU],
            static::COL_STORES => $this->createStoresLabels($storeNames),
            SpyProductOfferTableMap::COL_APPROVAL_STATUS => $this->createApprovalStatusLabel(
                (string)$item[SpyProductOfferTableMap::COL_APPROVAL_STATUS],
            ),
            SpyProductOfferTableMap::COL_IS_ACTIVE => $this->createActiveLabel(
                (bool)$item[SpyProductOfferTableMap::COL_IS_ACTIVE],
            ),
        ];

        if (!$this->hasActions()) {
            return $rowData;
        }

        $rowData[static::COL_ACTIONS] = $this->buildLinks($item);

        return $rowData;
    }

    protected function hasActions(): bool
    {
        return $this->productOfferViewUrl !== null || $this->productOfferEditUrl !== null;
    }

    /**
     * @param array<string, mixed> $item
     */
    protected function buildLinks(array $item): string
    {
        $buttons = [];
        $idProductOffer = $item[SpyProductOfferTableMap::COL_ID_PRODUCT_OFFER];

        if ($this->productOfferViewUrl !== null) {
            $buttons[] = $this->generateViewButton(
                Url::generate($this->productOfferViewUrl, [
                    $this->productOfferViewUrlIdParameterName => $idProductOffer,
                ]),
                static::BUTTON_LABEL_VIEW,
            );
        }

        if ($this->productOfferEditUrl !== null) {
            $buttons[] = $this->generateEditButton(
                Url::generate($this->productOfferEditUrl, [
                    $this->productOfferEditUrlIdParameterName => $idProductOffer,
                ]),
                static::BUTTON_LABEL_EDIT,
            );
        }

        return implode(' ', $buttons);
    }

    /**
     * @param list<string> $storeNames
     */
    protected function createStoresLabels(array $storeNames): string
    {
        $storeLabels = [];
        foreach ($storeNames as $storeName) {
            $storeLabels[] = $this->generateLabel($storeName, static::CLASS_LABEL_STORE);
        }

        return implode(' ', $storeLabels);
    }

    protected function createApprovalStatusLabel(string $approvalStatus): string
    {
        return $this->generateLabel(
            $approvalStatus,
            static::CLASS_LABEL_MAP_APPROVAL_STATUS[$approvalStatus] ?? static::CLASS_LABEL_APPROVAL_STATUS_DEFAULT,
        );
    }

    protected function createActiveLabel(bool $isActive): string
    {
        if ($isActive) {
            return $this->generateLabel(
                static::VALUE_STATUS_ACTIVE,
                static::CLASS_LABEL_STATUS_ACTIVE,
            );
        }

        return $this->generateLabel(
            static::VALUE_STATUS_INACTIVE,
            static::CLASS_LABEL_STATUS_INACTIVE,
        );
    }
}
