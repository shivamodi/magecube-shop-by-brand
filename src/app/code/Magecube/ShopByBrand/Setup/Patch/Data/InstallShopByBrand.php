<?php
declare(strict_types=1);

namespace Magecube\ShopByBrand\Setup\Patch\Data;

use Magento\Catalog\Model\Product;
use Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface;
use Magento\Eav\Setup\EavSetupFactory;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;

class InstallShopByBrand implements DataPatchInterface
{
    private const BRANDS = [
        ['name' => 'Magecube', 'slug' => 'magecube', 'featured' => 1, 'sort' => 10, 'short' => 'House label for everyday Magento apparel and gear.'],
        ['name' => 'Luna Apparel', 'slug' => 'luna-apparel', 'featured' => 1, 'sort' => 20, 'short' => 'Soft layers and easy staples for daily wear.'],
        ['name' => 'Atlas Gear', 'slug' => 'atlas-gear', 'featured' => 1, 'sort' => 30, 'short' => 'Training gear built for movement and travel.'],
        ['name' => 'Northwind', 'slug' => 'northwind', 'featured' => 1, 'sort' => 40, 'short' => 'Weather-ready outerwear and accessories.'],
        ['name' => 'Solace', 'slug' => 'solace', 'featured' => 0, 'sort' => 50, 'short' => 'Relaxed essentials with a clean finish.'],
        ['name' => 'Kinetic', 'slug' => 'kinetic', 'featured' => 0, 'sort' => 60, 'short' => 'Performance pieces for studio and street.'],
    ];

    public function __construct(
        private readonly ModuleDataSetupInterface $moduleDataSetup,
        private readonly EavSetupFactory $eavSetupFactory,
        private readonly ResourceConnection $resourceConnection
    ) {
    }

    public function apply(): self
    {
        $this->moduleDataSetup->getConnection()->startSetup();
        $eavSetup = $this->eavSetupFactory->create(['setup' => $this->moduleDataSetup]);

        $eavSetup->updateAttribute(Product::ENTITY, 'manufacturer', [
            'is_filterable' => 1,
            'is_filterable_in_search' => 1,
            'is_visible_on_front' => 1,
            'used_in_product_listing' => 1,
            'is_visible' => 1,
            'is_user_defined' => 1,
            'frontend_label' => 'Brand',
            'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
        ]);

        foreach ($eavSetup->getAllAttributeSetIds(Product::ENTITY) as $setId) {
            $groupId = $eavSetup->getAttributeGroupId(Product::ENTITY, $setId, 'Product Details')
                ?: $eavSetup->getDefaultAttributeGroupId(Product::ENTITY, $setId);
            $eavSetup->addAttributeToSet(Product::ENTITY, $setId, $groupId, 'manufacturer');
        }

        $optionIds = $this->ensureBrandOptions($eavSetup);
        $table = $this->resourceConnection->getTableName('magecube_brand');
        $hasBrands = (int) $this->resourceConnection->getConnection()->fetchOne(
            $this->resourceConnection->getConnection()->select()->from($table, ['cnt' => 'COUNT(*)'])
        ) > 0;
        if (!$hasBrands) {
            $this->assignProducts($optionIds);
        }
        $this->insertBrandRows($optionIds);

        $this->moduleDataSetup->getConnection()->endSetup();
        return $this;
    }

    /**
     * @return array<string,int>
     */
    private function ensureBrandOptions($eavSetup): array
    {
        $attributeId = (int) $eavSetup->getAttributeId(Product::ENTITY, 'manufacturer');
        $connection = $this->resourceConnection->getConnection();
        $existing = $connection->fetchPairs(
            $connection->select()
                ->from(['o' => $this->resourceConnection->getTableName('eav_attribute_option')], [])
                ->join(
                    ['v' => $this->resourceConnection->getTableName('eav_attribute_option_value')],
                    'v.option_id = o.option_id AND v.store_id = 0',
                    ['value', 'option_id']
                )
                ->where('o.attribute_id = ?', $attributeId)
        );

        $optionIds = [];
        $sort = 0;
        foreach (self::BRANDS as $brand) {
            $sort++;
            if (isset($existing[$brand['name']])) {
                $optionIds[$brand['slug']] = (int) $existing[$brand['name']];
                continue;
            }
            $connection->insert($this->resourceConnection->getTableName('eav_attribute_option'), [
                'attribute_id' => $attributeId,
                'sort_order' => $sort,
            ]);
            $optionId = (int) $connection->lastInsertId();
            $connection->insert($this->resourceConnection->getTableName('eav_attribute_option_value'), [
                'option_id' => $optionId,
                'store_id' => 0,
                'value' => $brand['name'],
            ]);
            $optionIds[$brand['slug']] = $optionId;
        }

        return $optionIds;
    }

    /**
     * @param array<string,int> $optionIds
     */
    private function assignProducts(array $optionIds): void
    {
        $connection = $this->resourceConnection->getConnection();
        $entityTypeId = (int) $connection->fetchOne(
            $connection->select()
                ->from($this->resourceConnection->getTableName('eav_entity_type'), ['entity_type_id'])
                ->where('entity_type_code = ?', 'catalog_product')
        );
        $attributeId = (int) $connection->fetchOne(
            $connection->select()
                ->from($this->resourceConnection->getTableName('eav_attribute'), ['attribute_id'])
                ->where('attribute_code = ?', 'manufacturer')
                ->where('entity_type_id = ?', $entityTypeId)
        );
        $ids = array_values($optionIds);
        $products = $connection->fetchAll(
            $connection->select()->from(
                $this->resourceConnection->getTableName('catalog_product_entity'),
                ['entity_id', 'sku']
            )
        );

        $table = $this->resourceConnection->getTableName('catalog_product_entity_int');
        foreach ($products as $product) {
            $index = abs(crc32((string) $product['sku'])) % count($ids);
            $connection->insertOnDuplicate($table, [
                'attribute_id' => $attributeId,
                'store_id' => 0,
                'entity_id' => (int) $product['entity_id'],
                'value' => $ids[$index],
            ], ['value']);
        }
    }

    /**
     * @param array<string,int> $optionIds
     */
    private function insertBrandRows(array $optionIds): void
    {
        $connection = $this->resourceConnection->getConnection();
        $table = $this->resourceConnection->getTableName('magecube_brand');
        foreach (self::BRANDS as $brand) {
            $exists = $connection->fetchOne(
                $connection->select()->from($table, ['brand_id'])->where('slug = ?', $brand['slug'])
            );
            if ($exists) {
                continue;
            }
            $connection->insert($table, [
                'option_id' => $optionIds[$brand['slug']],
                'name' => $brand['name'],
                'slug' => $brand['slug'],
                'logo' => 'magecube/brand/' . $brand['slug'] . '.svg',
                'short_description' => $brand['short'],
                'description' => $brand['short'] . ' Browse the full ' . $brand['name'] . ' catalog and filter by size, color, and price.',
                'is_featured' => $brand['featured'],
                'is_active' => 1,
                'sort_order' => $brand['sort'],
                'meta_title' => $brand['name'] . ' | Shop by Brand',
                'meta_description' => $brand['short'],
            ]);
        }
    }

    public static function getDependencies(): array
    {
        return [];
    }

    public function getAliases(): array
    {
        return [];
    }
}
