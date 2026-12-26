<?php
declare(strict_types=1);

namespace Magecube\ShopByBrand\ViewModel;

use Magecube\ShopByBrand\Api\BrandRepositoryInterface;
use Magento\Catalog\Model\Layer\Filter\Item;
use Magento\Framework\UrlInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Store\Model\StoreManagerInterface;

class BrandLogo implements ArgumentInterface
{
    public function __construct(
        private readonly BrandRepositoryInterface $brandRepository,
        private readonly StoreManagerInterface $storeManager
    ) {
    }

    public function getLogoUrl(Item $item): ?string
    {
        $brand = $this->brandRepository->getByOptionId((int) $item->getValue());
        if ($brand === null || !$brand->getLogo()) {
            return null;
        }
        $logo = $brand->getLogo();
        if (str_starts_with($logo, 'http')) {
            return $logo;
        }
        return rtrim($this->storeManager->getStore()->getBaseUrl(UrlInterface::URL_TYPE_MEDIA), '/')
            . '/' . ltrim($logo, '/');
    }
}
