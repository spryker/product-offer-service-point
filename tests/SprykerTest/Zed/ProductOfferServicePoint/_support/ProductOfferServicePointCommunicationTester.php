<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\ProductOfferServicePoint;

use Codeception\Actor;
use Codeception\Stub;
use Symfony\Component\HttpFoundation\Request;
use Twig\Environment;
use Twig\Loader\ChainLoader;

/**
 * Inherited Methods
 *
 * @method void wantToTest($text)
 * @method void wantTo($text)
 * @method void execute($callable)
 * @method void expectTo($prediction)
 * @method void expect($prediction)
 * @method void amGoingTo($argumentation)
 * @method void am($role)
 * @method void lookForwardTo($achieveValue)
 * @method void comment($description)
 * @method void pause()
 *
 * @SuppressWarnings(PHPMD)
 */
class ProductOfferServicePointCommunicationTester extends Actor
{
    use _generated\ProductOfferServicePointCommunicationTesterActions;

    public const string RENDERED_MARKUP = 'rendered';

    /**
     * @uses \Spryker\Zed\Twig\Communication\Plugin\Application\TwigApplicationPlugin::SERVICE_TWIG
     */
    protected const string SERVICE_TWIG = 'twig';

    /**
     * @uses \Spryker\Zed\Gui\Communication\Table\AbstractTable::getRequest()
     */
    protected const string SERVICE_REQUEST = 'request';

    /**
     * @uses \Spryker\Zed\Gui\Communication\Table\AbstractTable::getSearchTerm()
     */
    protected const string PARAM_SEARCH = 'search';

    /**
     * @uses \Spryker\Zed\Gui\Communication\Table\AbstractTable::PARAMETER_VALUE
     */
    protected const string PARAM_SEARCH_VALUE = 'value';

    public function addGuiTableDependencies(?string $searchTerm = null): void
    {
        $this->getContainer()->set(static::SERVICE_TWIG, $this->createTwigMock());
        $this->getContainer()->set(static::SERVICE_REQUEST, $this->createTableRequest($searchTerm));
    }

    protected function createTableRequest(?string $searchTerm): Request
    {
        if ($searchTerm === null) {
            return Request::create('/');
        }

        return Request::create('/', Request::METHOD_GET, [
            static::PARAM_SEARCH => [static::PARAM_SEARCH_VALUE => $searchTerm],
        ]);
    }

    protected function createTwigMock(): Environment
    {
        return Stub::makeEmpty(Environment::class, [
            'render' => static::RENDERED_MARKUP,
            'getLoader' => new ChainLoader(),
        ]);
    }
}
