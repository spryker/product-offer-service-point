<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductOfferServicePoint\Communication\Controller;

use Spryker\Zed\Kernel\Communication\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

/**
 * @method \Spryker\Zed\ProductOfferServicePoint\Communication\ProductOfferServicePointCommunicationFactory getFactory()
 * @method \Spryker\Zed\ProductOfferServicePoint\Business\ProductOfferServicePointFacadeInterface getFacade()
 * @method \Spryker\Zed\ProductOfferServicePoint\Persistence\ProductOfferServicePointRepositoryInterface getRepository()
 */
class ServicePointProductOfferController extends AbstractController
{
    /**
     * @uses \Spryker\Zed\ServicePoint\Communication\Controller\ViewController::PARAM_ID_SERVICE_POINT
     */
    protected const string PARAM_ID_SERVICE_POINT = 'id-service-point';

    public function tableAction(Request $request): JsonResponse
    {
        $idServicePoint = $this->castId($request->query->get(static::PARAM_ID_SERVICE_POINT));

        return $this->jsonResponse(
            $this->getFactory()->createServicePointProductOfferTable($idServicePoint)->fetchData(),
        );
    }
}
