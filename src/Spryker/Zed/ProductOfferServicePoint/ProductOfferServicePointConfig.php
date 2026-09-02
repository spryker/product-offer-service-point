<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductOfferServicePoint;

use Spryker\Zed\Kernel\AbstractBundleConfig;

class ProductOfferServicePointConfig extends AbstractBundleConfig
{
    protected const int PRODUCT_OFFER_SERVICES_PROCESS_BATCH_SIZE = 1000;

    protected const string PARAM_ID_PRODUCT_OFFER_EDIT_URL = 'id-product-offer';

    protected const string PARAM_ID_PRODUCT_OFFER_VIEW_URL = 'id-product-offer';

    /**
     * @api
     */
    public function getProductOfferServicesProcessBatchSize(): int
    {
        return static::PRODUCT_OFFER_SERVICES_PROCESS_BATCH_SIZE;
    }

    /**
     * Specification:
     * - Returns the Back Office URL of the product offer edit page.
     * - Returns `null` when no edit page is available, in which case no edit action is rendered.
     * - MUST return a value that is stable across the page and AJAX requests of one table render.
     *
     * @api
     */
    public function findProductOfferEditUrl(): ?string
    {
        return null;
    }

    /**
     * Specification:
     * - Returns the request parameter name carrying the product offer ID for the edit URL.
     *
     * @api
     */
    public function getProductOfferEditUrlIdParameterName(): string
    {
        return static::PARAM_ID_PRODUCT_OFFER_EDIT_URL;
    }

    /**
     * Specification:
     * - Returns the Back Office URL of the product offer view page.
     * - Returns `null` when no view page is available, in which case no view action is rendered.
     * - MUST return a value that is stable across the page and AJAX requests of one table render.
     *
     * @api
     */
    public function findProductOfferViewUrl(): ?string
    {
        return null;
    }

    /**
     * Specification:
     * - Returns the request parameter name carrying the product offer ID for the view URL.
     *
     * @api
     */
    public function getProductOfferViewUrlIdParameterName(): string
    {
        return static::PARAM_ID_PRODUCT_OFFER_VIEW_URL;
    }
}
