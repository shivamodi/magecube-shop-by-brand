<?php
declare(strict_types=1);

namespace Magecube\ShopByBrand\Controller\Adminhtml\Brand;

use Magecube\ShopByBrand\Api\BrandRepositoryInterface;
use Magecube\ShopByBrand\Controller\Adminhtml\Brand;
use Magento\Framework\App\Action\HttpPostActionInterface;

class Delete extends Brand implements HttpPostActionInterface
{
    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        \Magento\Framework\Registry $coreRegistry,
        private readonly BrandRepositoryInterface $brandRepository
    ) {
        parent::__construct($context, $coreRegistry);
    }

    public function execute()
    {
        $id = (int) $this->getRequest()->getParam('brand_id');
        $redirect = $this->resultRedirectFactory->create();
        try {
            $this->brandRepository->delete($this->brandRepository->getById($id));
            $this->messageManager->addSuccessMessage(__('Brand deleted.'));
        } catch (\Throwable $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
        }
        return $redirect->setPath('*/*/');
    }
}
