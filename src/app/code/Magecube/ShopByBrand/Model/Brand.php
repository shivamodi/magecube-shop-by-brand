<?php
declare(strict_types=1);

namespace Magecube\ShopByBrand\Model;

use Magecube\ShopByBrand\Api\Data\BrandInterface;
use Magecube\ShopByBrand\Model\ResourceModel\Brand as BrandResource;
use Magento\Framework\Model\AbstractModel;

class Brand extends AbstractModel implements BrandInterface
{
    protected function _construct(): void
    {
        $this->_init(BrandResource::class);
    }

    public function getBrandId(): ?int
    {
        $id = $this->getData(self::BRAND_ID);
        return $id !== null ? (int) $id : null;
    }

    public function getOptionId(): int
    {
        return (int) $this->getData(self::OPTION_ID);
    }

    public function getName(): string
    {
        return (string) $this->getData(self::NAME);
    }

    public function getSlug(): string
    {
        return (string) $this->getData(self::SLUG);
    }

    public function getLogo(): ?string
    {
        $logo = $this->getData(self::LOGO);
        return $logo !== null && $logo !== '' ? (string) $logo : null;
    }

    public function getShortDescription(): ?string
    {
        $value = $this->getData(self::SHORT_DESCRIPTION);
        return $value !== null && $value !== '' ? (string) $value : null;
    }

    public function getDescription(): ?string
    {
        $value = $this->getData(self::DESCRIPTION);
        return $value !== null && $value !== '' ? (string) $value : null;
    }

    public function isFeatured(): bool
    {
        return (bool) $this->getData(self::IS_FEATURED);
    }

    public function isActive(): bool
    {
        return (bool) $this->getData(self::IS_ACTIVE);
    }

    public function getSortOrder(): int
    {
        return (int) $this->getData(self::SORT_ORDER);
    }

    public function getMetaTitle(): ?string
    {
        $value = $this->getData(self::META_TITLE);
        return $value !== null && $value !== '' ? (string) $value : null;
    }

    public function getMetaDescription(): ?string
    {
        $value = $this->getData(self::META_DESCRIPTION);
        return $value !== null && $value !== '' ? (string) $value : null;
    }
}
