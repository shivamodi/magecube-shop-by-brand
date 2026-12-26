# Installation

Install Hyvä Default Theme first. Brand storefront templates use Hyvä layout and Tailwind classes.

Clone the repository, or unpack the release zip, then copy the module and sample logos into Magento.

```bash
git clone https://github.com/shivamodi/magecube-shop-by-brand.git
```

## 1. Copy the files

```bash
MAGENTO_ROOT=/var/www/html
PACKAGE=/path/to/magecube-shop-by-brand

mkdir -p "$MAGENTO_ROOT/app/code/Magecube"
mkdir -p "$MAGENTO_ROOT/pub/media/magecube/brand"

cp -a "$PACKAGE/src/app/code/Magecube/ShopByBrand" \
  "$MAGENTO_ROOT/app/code/Magecube/ShopByBrand"

cp -a "$PACKAGE/media/magecube/brand/." \
  "$MAGENTO_ROOT/pub/media/magecube/brand/"
```

## 2. Composer path install (optional)

```bash
cd /var/www/html
composer config repositories.magecube-shop-by-brand path /path/to/magecube-shop-by-brand/src/app/code/Magecube/ShopByBrand
composer require magecube/module-shop-by-brand:@dev
```

If Composer only drops the package into `vendor/`, use the copy method above. Copy the sample logos into `pub/media/magecube/brand/` either way.

## 3. Enable the module

```bash
cd /var/www/html
php bin/magento module:enable Magecube_ShopByBrand
php bin/magento setup:upgrade
php bin/magento cache:flush
```

`setup:upgrade` creates the `magecube_brand` table, labels the `manufacturer` attribute as Brand, and inserts sample brands when the table is empty.

In production mode, also compile and deploy static content:

```bash
php bin/magento setup:di:compile
php bin/magento setup:static-content:deploy -f
php bin/magento cache:flush
```

## 4. Confirm the storefront

1. Open `/brands`.
2. Open a brand page such as `/brands/magecube`.
3. Open a product and confirm the Brand link under the product name.
4. In Admin, open **Catalog → Shop by Brand** and edit a brand.

Assign products to a brand with the product **Brand** (`manufacturer`) attribute.

## 5. Optional: Layered Navigation

Install `magecube/module-layered-navigation` if you want Hyvä multi-select filters. With both modules enabled, Brand filter values show brand logos.

## 6. Rebuild theme CSS (optional)

If the store rebuilds Hyvä Tailwind CSS, add the module templates to the theme content paths:

```json
{
  "src": "app/code/Magecube/ShopByBrand"
}
```

Then rebuild the theme CSS.
