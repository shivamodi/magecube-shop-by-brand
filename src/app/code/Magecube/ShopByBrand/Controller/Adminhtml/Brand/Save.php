<?php
declare(strict_types=1);

namespace Magecube\ShopByBrand\Controller\Adminhtml\Brand;

use Magecube\ShopByBrand\Api\BrandRepositoryInterface;
use Magecube\ShopByBrand\Controller\Adminhtml\Brand;
use Magecube\ShopByBrand\Model\BrandFactory;
use Magento\Catalog\Model\Product;
use Magento\Eav\Api\AttributeOptionManagementInterface;
use Magento\Eav\Api\Data\AttributeOptionInterfaceFactory;
use Magento\Eav\Model\Config as EavConfig;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\Filesystem;
use Magento\MediaStorage\Model\File\UploaderFactory;

class Save extends Brand implements HttpPostActionInterface
{
    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        \Magento\Framework\Registry $coreRegistry,
        private readonly BrandRepositoryInterface $brandRepository,
        private readonly BrandFactory $brandFactory,
        private readonly EavConfig $eavConfig,
        private readonly AttributeOptionManagementInterface $optionManagement,
        private readonly AttributeOptionInterfaceFactory $optionFactory,
        private readonly UploaderFactory $uploaderFactory,
        private readonly Filesystem $filesystem
    ) {
        parent::__construct($context, $coreRegistry);
    }

    public function execute()
    {
        $data = (array) $this->getRequest()->getPostValue();
        $redirect = $this->resultRedirectFactory->create();
        if ($data === []) {
            return $redirect->setPath('*/*/');
        }

        try {
            $id = (int) ($data['brand_id'] ?? 0);
            $brand = $id ? $this->brandRepository->getById($id) : $this->brandFactory->create();
            $name = trim((string) ($data['name'] ?? ''));
            $slug = $this->slugify((string) ($data['slug'] ?? $name));
            if ($name === '' || $slug === '') {
                throw new \InvalidArgumentException('Name and slug are required.');
            }

            $optionId = (int) ($data['option_id'] ?? $brand->getOptionId());
            if ($optionId <= 0) {
                $optionId = $this->createManufacturerOption($name);
            }

            $logo = (string) ($brand->getLogo() ?? '');
            if (!empty($_FILES['logo']['name'])) {
                $logo = $this->uploadLogo();
            }

            $brand->addData([
                'option_id' => $optionId,
                'name' => $name,
                'slug' => $slug,
                'logo' => $logo,
                'short_description' => trim((string) ($data['short_description'] ?? '')),
                'description' => trim((string) ($data['description'] ?? '')),
                'is_featured' => !empty($data['is_featured']) ? 1 : 0,
                'is_active' => !empty($data['is_active']) ? 1 : 0,
                'sort_order' => (int) ($data['sort_order'] ?? 0),
                'meta_title' => trim((string) ($data['meta_title'] ?? '')),
                'meta_description' => trim((string) ($data['meta_description'] ?? '')),
            ]);
            $this->brandRepository->save($brand);
            $this->messageManager->addSuccessMessage(__('Brand saved.'));
            return $redirect->setPath('*/*/edit', ['brand_id' => $brand->getBrandId()]);
        } catch (\Throwable $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
            return $redirect->setPath('*/*/edit', ['brand_id' => (int) ($data['brand_id'] ?? 0)]);
        }
    }

    private function createManufacturerOption(string $name): int
    {
        $attribute = $this->eavConfig->getAttribute(Product::ENTITY, 'manufacturer');
        $option = $this->optionFactory->create();
        $option->setLabel($name);
        $option->setSortOrder(0);
        $option->setIsDefault(false);
        $this->optionManagement->add(Product::ENTITY, (string) $attribute->getAttributeId(), $option);

        $attribute = $this->eavConfig->getAttribute(Product::ENTITY, 'manufacturer');
        foreach ($attribute->getSource()->getAllOptions(false) as $row) {
            if ((string) $row['label'] === $name) {
                return (int) $row['value'];
            }
        }
        throw new \RuntimeException('Could not create the manufacturer option.');
    }

    private function uploadLogo(): string
    {
        $uploader = $this->uploaderFactory->create(['fileId' => 'logo']);
        $uploader->setAllowedExtensions(['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp']);
        $uploader->setAllowRenameFiles(true);
        $media = $this->filesystem->getDirectoryWrite(DirectoryList::MEDIA);
        $media->create('magecube/brand');
        $result = $uploader->save($media->getAbsolutePath('magecube/brand'));
        return 'magecube/brand/' . ltrim((string) $result['file'], '/');
    }

    private function slugify(string $value): string
    {
        $value = strtolower(trim($value));
        $value = preg_replace('/[^a-z0-9]+/', '-', $value) ?? '';
        return trim($value, '-');
    }
}
