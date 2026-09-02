<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductOfferServicePoint\Communication;

use Orm\Zed\ProductOffer\Persistence\SpyProductOfferQuery;
use Spryker\Zed\Kernel\Communication\AbstractCommunicationFactory;
use Spryker\Zed\ProductOfferServicePoint\Communication\Table\ServicePointProductOfferTable;
use Spryker\Zed\ProductOfferServicePoint\ProductOfferServicePointDependencyProvider;

/**
 * @method \Spryker\Zed\ProductOfferServicePoint\ProductOfferServicePointConfig getConfig()
 * @method \Spryker\Zed\ProductOfferServicePoint\Business\ProductOfferServicePointFacadeInterface getFacade()
 * @method \Spryker\Zed\ProductOfferServicePoint\Persistence\ProductOfferServicePointRepositoryInterface getRepository()
 * @method \Spryker\Zed\ProductOfferServicePoint\Persistence\ProductOfferServicePointEntityManagerInterface getEntityManager()
 */
class ProductOfferServicePointCommunicationFactory extends AbstractCommunicationFactory
{
    public function createServicePointProductOfferTable(int $idServicePoint): ServicePointProductOfferTable
    {
        return new ServicePointProductOfferTable(
            $this->getProductOfferPropelQuery(),
            $idServicePoint,
            $this->getConfig(),
        );
    }

    public function getProductOfferPropelQuery(): SpyProductOfferQuery
    {
        return $this->getProvidedDependency(ProductOfferServicePointDependencyProvider::PROPEL_QUERY_PRODUCT_OFFER);
    }
}
