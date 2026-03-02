<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductOfferServicePoint\Business\Expander;

use Generated\Shared\Transfer\IterableProductOfferServicesCriteriaTransfer;
use Generated\Shared\Transfer\ProductOfferServiceCollectionTransfer;

interface ProductOfferServiceExpanderInterface
{
    public function expandProductOfferServiceCollectionWithServicePoints(
        ProductOfferServiceCollectionTransfer $productOfferServiceCollectionTransfer
    ): ProductOfferServiceCollectionTransfer;

    public function expandProductOfferServiceCollectionWithProductOffersByIterableProductOfferServicesCriteria(
        ProductOfferServiceCollectionTransfer $productOfferServiceCollectionTransfer,
        IterableProductOfferServicesCriteriaTransfer $iterableProductOfferServicesCriteriaTransfer
    ): ProductOfferServiceCollectionTransfer;

    public function expandProductOfferServiceCollectionWithServicesByIterableProductOfferServicesCriteria(
        ProductOfferServiceCollectionTransfer $productOfferServiceCollectionTransfer,
        IterableProductOfferServicesCriteriaTransfer $iterableProductOfferServicesCriteriaTransfer
    ): ProductOfferServiceCollectionTransfer;
}
