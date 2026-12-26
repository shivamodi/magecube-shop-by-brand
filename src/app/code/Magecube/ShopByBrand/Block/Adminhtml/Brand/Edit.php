<?php
declare(strict_types=1);

namespace Magecube\ShopByBrand\Block\Adminhtml\Brand;

use Magecube\ShopByBrand\Model\Brand;
use Magento\Backend\Block\Template;
use Magento\Backend\Block\Template\Context;
use Magento\Catalog\Model\Product;
use Magento\Eav\Model\Config as EavConfig;
use Magento\Framework\Registry;
use Magento\Store\Model\StoreManagerInterface;

class Edit extends Template
{
    public function __construct(
        Context $context,
        private readonly Registry $coreRegistry,
        private readonly EavConfig $eavConfig,
        private readonly StoreManagerInterface $storeManager,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    public function getBrand(): ?Brand
    {
        $brand = $this->coreRegistry->registry('magecube_brand');
        return $brand instanceof Brand ? $brand : null;
    }

    public function getSaveUrl(): string
    {
        return $this->getUrl('*/*/save');
    }

    public function getBackUrl(): string
    {
        return $this->getUrl('*/*/');
    }

    /**
     * @return array<int,array{value:string,label:string}>
     */
    public function getManufacturerOptions(): array
    {
        $attribute = $this->eavConfig->getAttribute(Product::ENTITY, 'manufacturer');
        return $attribute->getSource()->getAllOptions(false);
    }

    public function getLogoUrl(?string $logo): ?string
    {
        if (!$logo) {
            return null;
        }
        return rtrim($this->storeManager->getStore()->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA), '/')
            . '/' . ltrim($logo, '/');
    }
}
