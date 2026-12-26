<?php
declare(strict_types=1);

namespace Magecube\ShopByBrand\Api\Data;

interface BrandInterface
{
    public const BRAND_ID = 'brand_id';
    public const OPTION_ID = 'option_id';
    public const NAME = 'name';
    public const SLUG = 'slug';
    public const LOGO = 'logo';
    public const SHORT_DESCRIPTION = 'short_description';
    public const DESCRIPTION = 'description';
    public const IS_FEATURED = 'is_featured';
    public const IS_ACTIVE = 'is_active';
    public const SORT_ORDER = 'sort_order';
    public const META_TITLE = 'meta_title';
    public const META_DESCRIPTION = 'meta_description';

    public function getBrandId(): ?int;
    public function getOptionId(): int;
    public function getName(): string;
    public function getSlug(): string;
    public function getLogo(): ?string;
    public function getShortDescription(): ?string;
    public function getDescription(): ?string;
    public function isFeatured(): bool;
    public function isActive(): bool;
    public function getSortOrder(): int;
    public function getMetaTitle(): ?string;
    public function getMetaDescription(): ?string;
}
