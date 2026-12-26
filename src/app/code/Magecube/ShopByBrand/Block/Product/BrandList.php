<?php
declare(strict_types=1);

namespace Magecube\ShopByBrand\Block\Product;

use Magecube\ShopByBrand\Api\BrandRepositoryInterface;
use Magento\Catalog\Api\CategoryRepositoryInterface;
use Magento\Catalog\Block\Product\Context;
use Magento\Catalog\Block\Product\ListProduct;
use Magento\Catalog\Helper\Output as OutputHelper;
use Magento\Catalog\Model\Layer\Resolver;
use Magento\Catalog\Model\Product\Visibility;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;
use Magento\Catalog\Pricing\Price\SpecialPriceBulkResolverInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Data\Helper\PostHelper;
use Magento\Framework\Url\Helper\Data as UrlHelper;

class BrandList extends ListProduct
{
    public function __construct(
        Context $context,
        PostHelper $postDataHelper,
        Resolver $layerResolver,
        CategoryRepositoryInterface $categoryRepository,
        UrlHelper $urlHelper,
        private readonly CollectionFactory $brandProductCollectionFactory,
        private readonly BrandRepositoryInterface $brandRepository,
        private readonly RequestInterface $request,
        private readonly Visibility $productVisibility,
        array $data = [],
        ?OutputHelper $outputHelper = null,
        ?SpecialPriceBulkResolverInterface $specialPriceBulkResolver = null,
        ?CollectionFactory $collectionFactory = null
    ) {
        parent::__construct(
            $context,
            $postDataHelper,
            $layerResolver,
            $categoryRepository,
            $urlHelper,
            $data,
            $outputHelper,
            $specialPriceBulkResolver,
            $collectionFactory
        );
    }

    protected function _getProductCollection()
    {
        if ($this->_productCollection === null) {
            $this->_productCollection = $this->initializeBrandCollection();
        }
        return $this->_productCollection;
    }

    private function initializeBrandCollection()
    {
        $slug = (string) $this->request->getParam('slug');
        $brand = $this->brandRepository->getBySlug($slug);
        $collection = $this->brandProductCollectionFactory->create();
        $collection->setVisibility($this->productVisibility->getVisibleInCatalogIds());
        $collection->addAttributeToSelect('*');
        $collection->addAttributeToFilter('manufacturer', $brand->getOptionId());
        $collection->addMinimalPrice();
        $collection->addFinalPrice();
        $collection->addTaxPercents();
        $collection->addUrlRewrite();
        return $collection;
    }

    protected function _beforeToHtml()
    {
        $collection = $this->_getProductCollection();
        $toolbar = $this->getToolbarBlock();
        $toolbar->setCollection($collection);
        $this->setChild('toolbar', $toolbar);

        if (!$collection->isLoaded()) {
            $collection->load();
        }

        return \Magento\Catalog\Block\Product\AbstractProduct::_beforeToHtml();
    }
}
