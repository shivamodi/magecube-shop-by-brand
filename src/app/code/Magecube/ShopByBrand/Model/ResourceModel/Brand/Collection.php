<?php
declare(strict_types=1);

namespace Magecube\ShopByBrand\Model\ResourceModel\Brand;

use Magecube\ShopByBrand\Model\Brand;
use Magecube\ShopByBrand\Model\ResourceModel\Brand as BrandResource;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    protected function _construct(): void
    {
        $this->_init(Brand::class, BrandResource::class);
    }
}
