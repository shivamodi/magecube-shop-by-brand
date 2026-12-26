<?php
declare(strict_types=1);

namespace Magecube\ShopByBrand\Controller\View;

use Magecube\ShopByBrand\Api\BrandRepositoryInterface;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Controller\Result\ForwardFactory;
use Magento\Framework\Registry;
use Magento\Framework\View\Result\PageFactory;

class Index implements HttpGetActionInterface
{
    public function __construct(
        private readonly PageFactory $pageFactory,
        private readonly ForwardFactory $forwardFactory,
        private readonly BrandRepositoryInterface $brandRepository,
        private readonly RequestInterface $request,
        private readonly Registry $registry
    ) {
    }

    public function execute()
    {
        $slug = (string) $this->request->getParam('slug');
        try {
            $brand = $this->brandRepository->getBySlug($slug);
        } catch (\Throwable) {
            return $this->forwardFactory->create()->forward('noroute');
        }

        $this->registry->register('magecube_brand', $brand);
        $page = $this->pageFactory->create();
        $page->getConfig()->getTitle()->set($brand->getMetaTitle() ?: $brand->getName());
        if ($brand->getMetaDescription()) {
            $page->getConfig()->setDescription($brand->getMetaDescription());
        }
        return $page;
    }
}
