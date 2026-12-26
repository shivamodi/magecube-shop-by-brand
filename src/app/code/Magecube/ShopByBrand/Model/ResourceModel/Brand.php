<?php
declare(strict_types=1);

namespace Magecube\ShopByBrand\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class Brand extends AbstractDb
{
    protected function _construct(): void
    {
        $this->_init('magecube_brand', 'brand_id');
    }
}
