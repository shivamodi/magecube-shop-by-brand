# Magecube Shop by Brand

Open-source Shop by Brand pages for Magento 2. Each brand has a logo, description, pretty URL, and product list. Magento Admin includes brand create, edit, and delete under **Catalog → Shop by Brand**.

The live demo is [https://dev.magecube.in/brands](https://dev.magecube.in/brands). Source: [https://github.com/shivamodi/magecube-shop-by-brand](https://github.com/shivamodi/magecube-shop-by-brand).

## What it does

- Brand index at `/brands` and brand pages at `/brands/{slug}`.
- Product brand link on the product page.
- Admin CRUD mapped to the Magento `manufacturer` attribute.
- Sample brand logos for a first install.
- Optional integration with Magecube Layered Navigation: brand logos appear in the Brand filter when both modules are enabled.

Layered navigation is a separate module: `magecube/module-layered-navigation`. Shop by Brand works without it. Magento’s default layered navigation can still filter by Brand.

## Requirements

- Magento Open Source 2.4.7 or later (developed on 2.4.9)
- PHP 8.2 or later
- Hyvä Default Theme, for the storefront templates in this package

## Quick start

See [docs/INSTALL.md](docs/INSTALL.md).

```bash
php bin/magento module:enable Magecube_ShopByBrand
php bin/magento setup:upgrade
php bin/magento cache:flush
```

## License

This package is dual-licensed under [OSL-3.0](LICENSE.txt) and [AFL-3.0](LICENSE_AFL.txt). See [NOTICE](NOTICE).
