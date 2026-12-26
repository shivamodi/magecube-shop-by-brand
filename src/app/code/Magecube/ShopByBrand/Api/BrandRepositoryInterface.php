<?php
declare(strict_types=1);

namespace Magecube\ShopByBrand\Api;

use Magecube\ShopByBrand\Api\Data\BrandInterface;

interface BrandRepositoryInterface
{
    public function save(BrandInterface $brand): BrandInterface;

    public function getById(int $brandId): BrandInterface;

    public function getBySlug(string $slug): BrandInterface;

    public function getByOptionId(int $optionId): ?BrandInterface;

    public function delete(BrandInterface $brand): bool;

    /**
     * @return BrandInterface[]
     */
    public function getActiveList(): array;
}
