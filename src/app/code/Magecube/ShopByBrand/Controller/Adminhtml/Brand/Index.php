<?php
declare(strict_types=1);

namespace Magecube\ShopByBrand\Controller\Adminhtml\Brand;

use Magecube\ShopByBrand\Controller\Adminhtml\Brand;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\View\Result\PageFactory;

class Index extends Brand implements HttpGetActionInterface
{
    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        \Magento\Framework\Registry $coreRegistry,
        private readonly PageFactory $resultPageFactory
    ) {
        parent::__construct($context, $coreRegistry);
    }

    public function execute()
    {
        $page = $this->resultPageFactory->create();
        $page->setActiveMenu('Magecube_ShopByBrand::brands');
        $page->getConfig()->getTitle()->prepend(__('Shop by Brand'));
        return $page;
    }
}
