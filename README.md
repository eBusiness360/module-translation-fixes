<div align="center">

**English** · [Français](README.fr.md)

# Maxcode Translation Fixes for Magento 2

**Makes translatable the strings Magento forgets to translate. No translation included, works with every language.**

![License: MIT](https://img.shields.io/badge/license-MIT-1E4FA3)
![Magento 2.4](https://img.shields.io/badge/Magento-2.4.x-F26322)
![PHP 8.1+](https://img.shields.io/badge/PHP-8.1%2B-777BB4)
![Packagist](https://img.shields.io/packagist/v/maxcode/module-translation-fixes?color=0F1E4D)

</div>

## What it does

Makes translatable some strings that Magento displays without passing them through `__()` or `$t()`.
**It contains no translation and works for every language**: the translations come from your
language pack (for French, [`maxcode/language-fr_fr`](https://github.com/eBusiness360/language-fr_fr)).

| Fix | Strings made translatable |
|---|---|
| “Login as Customer” button (customer and order pages) | `Login as Customer` |
| Admin media gallery | `Manage Gallery`, `Media Gallery` (also repairs the “Delete Images” mode once they are translated) |
| Image deletion confirmation | `Used In` (the “used in the following content” warning survives its translation) |
| Admin grids: active filters bar, attribute picker of the product form | `Active filters:`, `Selected Attributes:` (their templates escape the colon, so the JavaScript dictionary never matched them) |
| Pagination of every admin grid | `of %1` (“of 980” next to the page number) |
| Mass action confirmation of every admin grid | `(%1 record)`, `(%1 records)` (“(1 record)” after the question) |
| Configurable product, variations matrix | `Choose a different Product` |
| “Startup Page” setting | every admin menu title of the list |
| Page layouts (CMS grid filter, default layouts) | `1 column`, `2 columns with right bar`, `Page -- Full Width`… |
| CAPTCHA “Forms” lists (customer and admin) | `Create user`, `Forgot password`, `Checkout/Placing Order`… |
| Themes page | page title `Themes` |
| Tax rule, list of tax rates | `Add`, `Edit`, `Delete`, `Cancel`, `Enter new option`, `Add new value`, `selected`, `Click to edit` |
| Date pickers | hidden labels `Select month`, `Select year` |
| Order history (customer account, admin order page) | `Order Placed by Store Administrator` (comment added by Magento to every order placed from the admin, stored untranslated; also fixes past orders) |

## Installation

```bash
composer require maxcode/module-translation-fixes
bin/magento setup:upgrade
```

## Changelog

See [CHANGELOG.md](CHANGELOG.md).

## License

MIT, © 2026 eBusiness360 – Maxime LESGUILLIER. See [LICENSE](LICENSE).
