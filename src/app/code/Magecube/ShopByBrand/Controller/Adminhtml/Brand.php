<?php
declare(strict_types=1);

namespace Magecube\ShopByBrand\Controller\Adminhtml;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Registry;

abstract class Brand extends Action
{
    public const ADMIN_RESOURCE = 'Magecube_ShopByBrand::brands';

    public function __construct(
        Context $context,
        protected readonly Registry $coreRegistry
    ) {
        parent::__construct($context);
    }
}
