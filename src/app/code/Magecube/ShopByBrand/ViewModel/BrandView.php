<?php
declare(strict_types=1);

namespace Magecube\ShopByBrand\ViewModel;

use Magecube\ShopByBrand\Api\BrandRepositoryInterface;
use Magecube\ShopByBrand\Api\Data\BrandInterface;
use Magento\Catalog\Model\Product;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Registry;
use Magento\Framework\UrlInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Store\Model\StoreManagerInterface;

class BrandView implements ArgumentInterface
{
    public function __construct(
        private readonly BrandRepositoryInterface $brandRepository,
        private readonly RequestInterface $request,
        private readonly Registry $registry,
        private readonly StoreManagerInterface $storeManager,
        private readonly UrlInterface $url
    ) {
    }

    public function getBrand(): ?BrandInterface
    {
        $brand = $this->registry->registry('magecube_brand');
        if ($brand instanceof BrandInterface) {
            return $brand;
        }
        $slug = (string) $this->request->getParam('slug');
        if ($slug === '') {
            return null;
        }
        try {
            return $this->brandRepository->getBySlug($slug);
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * @return BrandInterface[]
     */
    public function getBrands(): array
    {
        return $this->brandRepository->getActiveList();
    }

    public function getLogoUrl(?BrandInterface $brand): ?string
    {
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

    public function getBrandUrl(BrandInterface $brand): string
    {
        return $this->url->getUrl('brands/' . $brand->getSlug());
    }

    public function getBrandUrlByOptionId(int $optionId): ?string
    {
        $brand = $this->brandRepository->getByOptionId($optionId);
        if ($brand === null || !$brand->isActive()) {
            return null;
        }
        return $this->getBrandUrl($brand);
    }

    public function getIndexUrl(): string
    {
        return $this->url->getUrl('brands');
    }

    public function getCurrentProduct(): ?Product
    {
        $product = $this->registry->registry('current_product') ?: $this->registry->registry('product');
        return $product instanceof Product ? $product : null;
    }
}
