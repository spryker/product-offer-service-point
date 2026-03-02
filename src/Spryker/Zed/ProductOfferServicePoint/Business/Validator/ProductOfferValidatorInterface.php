<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductOfferServicePoint\Business\Validator;

use Generated\Shared\Transfer\ProductOfferServiceCollectionResponseTransfer;

interface ProductOfferValidatorInterface
{
    public function validate(
        ProductOfferServiceCollectionResponseTransfer $productOfferServiceCollectionResponseTransfer
    ): ProductOfferServiceCollectionResponseTransfer;
}
