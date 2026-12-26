<?php
declare(strict_types=1);

namespace Magecube\ShopByBrand\Controller\Adminhtml\Brand;

use Magecube\ShopByBrand\Api\BrandRepositoryInterface;
use Magecube\ShopByBrand\Controller\Adminhtml\Brand;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\View\Result\PageFactory;

class Edit extends Brand implements HttpGetActionInterface
{
    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        \Magento\Framework\Registry $coreRegistry,
        private readonly PageFactory $resultPageFactory,
        private readonly BrandRepositoryInterface $brandRepository
    ) {
        parent::__construct($context, $coreRegistry);
    }

    public function execute()
    {
        $id = (int) $this->getRequest()->getParam('brand_id');
        if ($id) {
            try {
                $brand = $this->brandRepository->getById($id);
                $this->coreRegistry->register('magecube_brand', $brand);
            } catch (\Throwable) {
                $this->messageManager->addErrorMessage(__('This brand no longer exists.'));
                return $this->resultRedirectFactory->create()->setPath('*/*/');
            }
        }

        $page = $this->resultPageFactory->create();
        $page->setActiveMenu('Magecube_ShopByBrand::brands');
        $page->getConfig()->getTitle()->prepend($id ? __('Edit Brand') : __('New Brand'));
        return $page;
    }
}
