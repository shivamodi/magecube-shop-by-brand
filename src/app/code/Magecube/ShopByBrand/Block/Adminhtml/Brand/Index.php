<?php
declare(strict_types=1);

namespace Magecube\ShopByBrand\Block\Adminhtml\Brand;

use Magecube\ShopByBrand\Model\ResourceModel\Brand\CollectionFactory;
use Magento\Backend\Block\Template;
use Magento\Backend\Block\Template\Context;

class Index extends Template
{
    public function __construct(
        Context $context,
        private readonly CollectionFactory $collectionFactory,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    public function getBrands()
    {
        $collection = $this->collectionFactory->create();
        $collection->setOrder('sort_order', 'ASC');
        return $collection;
    }

    public function getEditUrl(int $id): string
    {
        return $this->getUrl('*/*/edit', ['brand_id' => $id]);
    }

    public function getNewUrl(): string
    {
        return $this->getUrl('*/*/new');
    }

    public function getDeleteUrl(int $id): string
    {
        return $this->getUrl('*/*/delete', ['brand_id' => $id]);
    }
}
