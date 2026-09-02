<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductOfferServicePoint\Communication\Plugin\ServicePoint;

use Generated\Shared\Transfer\ServicePointTransfer;
use Spryker\Zed\Kernel\Communication\AbstractPlugin;
use Spryker\Zed\ServicePoint\Dependency\Plugin\ServicePointViewSectionPluginInterface;

/**
 * @method \Spryker\Zed\ProductOfferServicePoint\Communication\ProductOfferServicePointCommunicationFactory getFactory()
 * @method \Spryker\Zed\ProductOfferServicePoint\ProductOfferServicePointConfig getConfig()
 */
class ProductOfferServicePointViewSectionPlugin extends AbstractPlugin implements ServicePointViewSectionPluginInterface
{
    protected const string TEMPLATE_PATH = '@ProductOfferServicePoint/_partials/service-point-product-offers.twig';

    protected const string DATA_KEY_TABLE = 'servicePointProductOfferTable';

    /**
     * {@inheritDoc}
     * - Returns template for the product offers connected to the service point.
     *
     * @api
     */
    public function getTemplate(): string
    {
        return static::TEMPLATE_PATH;
    }

    /**
     * {@inheritDoc}
     * - Returns the rendered table of product offers connected to the given service point.
     *
     * @api
     *
     * @return array<string, mixed>
     */
    public function getData(ServicePointTransfer $servicePointTransfer): array
    {
        return [
            static::DATA_KEY_TABLE => $this->getFactory()
                ->createServicePointProductOfferTable($servicePointTransfer->getIdServicePointOrFail())
                ->render(),
        ];
    }
}
