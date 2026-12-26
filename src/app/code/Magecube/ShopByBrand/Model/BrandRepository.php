<?php
declare(strict_types=1);

namespace Magecube\ShopByBrand\Model;

use Magecube\ShopByBrand\Api\BrandRepositoryInterface;
use Magecube\ShopByBrand\Api\Data\BrandInterface;
use Magecube\ShopByBrand\Model\ResourceModel\Brand as BrandResource;
use Magecube\ShopByBrand\Model\ResourceModel\Brand\CollectionFactory;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;

class BrandRepository implements BrandRepositoryInterface
{
    public function __construct(
        private readonly BrandResource $resource,
        private readonly BrandFactory $brandFactory,
        private readonly CollectionFactory $collectionFactory
    ) {
    }

    public function save(BrandInterface $brand): BrandInterface
    {
        try {
            $this->resource->save($brand);
        } catch (\Throwable $e) {
            throw new CouldNotSaveException(__('Could not save the brand: %1', $e->getMessage()), $e);
        }
        return $brand;
    }

    public function getById(int $brandId): BrandInterface
    {
        $brand = $this->brandFactory->create();
        $this->resource->load($brand, $brandId);
        if (!$brand->getBrandId()) {
            throw new NoSuchEntityException(__('Brand with id %1 does not exist.', $brandId));
        }
        return $brand;
    }

    public function getBySlug(string $slug): BrandInterface
    {
        $brand = $this->brandFactory->create();
        $this->resource->load($brand, $slug, BrandInterface::SLUG);
        if (!$brand->getBrandId() || !$brand->isActive()) {
            throw new NoSuchEntityException(__('Brand "%1" does not exist.', $slug));
        }
        return $brand;
    }

    public function getByOptionId(int $optionId): ?BrandInterface
    {
        $collection = $this->collectionFactory->create();
        $collection->addFieldToFilter(BrandInterface::OPTION_ID, $optionId);
        $collection->setPageSize(1);
        $brand = $collection->getFirstItem();
        return $brand->getBrandId() ? $brand : null;
    }

    public function delete(BrandInterface $brand): bool
    {
        $this->resource->delete($brand);
        return true;
    }

    public function getActiveList(): array
    {
        $collection = $this->collectionFactory->create();
        $collection->addFieldToFilter(BrandInterface::IS_ACTIVE, 1);
        $collection->setOrder(BrandInterface::SORT_ORDER, 'ASC');
        $collection->setOrder(BrandInterface::NAME, 'ASC');
        return array_values($collection->getItems());
    }
}
