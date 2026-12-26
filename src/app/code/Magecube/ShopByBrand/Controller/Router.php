<?php
declare(strict_types=1);

namespace Magecube\ShopByBrand\Controller;

use Magento\Framework\App\Action\Forward;
use Magento\Framework\App\ActionFactory;
use Magento\Framework\App\ActionInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\App\RouterInterface;

class Router implements RouterInterface
{
    public function __construct(
        private readonly ActionFactory $actionFactory
    ) {
    }

    public function match(RequestInterface $request): ?ActionInterface
    {
        $identifier = trim((string) $request->getPathInfo(), '/');
        if ($identifier === 'brands' || $identifier === 'brands/') {
            $request->setModuleName('brands')
                ->setControllerName('index')
                ->setActionName('index');
            return $this->actionFactory->create(Forward::class);
        }

        if (preg_match('#^brands/([a-z0-9\-]+)$#', $identifier, $matches)) {
            $request->setModuleName('brands')
                ->setControllerName('view')
                ->setActionName('index')
                ->setParam('slug', $matches[1]);
            return $this->actionFactory->create(Forward::class);
        }

        return null;
    }
}
