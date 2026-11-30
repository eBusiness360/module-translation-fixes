# Changelog — maxcode/module-translation-fixes

## [1.1.0] — 2026-11-30

### Fixed
- Admin grids: “Active filters:” (bar of the active filters, e.g. the order grid) and “Selected
  Attributes:” (attribute picker of the product form) stayed in English whatever the language pack.
  Their Knockout templates escape the colon (`translate="'Active filters\\:'"`): Magento builds the
  JavaScript dictionary (`js-translation.json`) from the raw file text, backslash included, while the
  page looks the phrase up without it, so the translation never matched. A JavaScript file, never
  loaded, now lists both phrases without the backslash so that the dictionary includes them.
  Requires a static content deployment.

## [1.0.3] — 2026-11-20

### Changed
- README: centered header with language switch and badges, French README (`README.fr.md`). No code change.

## [1.0.2] — 2026-11-20

### Changed
- README: Packagist version badge. No code change.

## [1.0.1] — 2026-10-07

### Changed
- `composer.json`: bilingual English / French description (shown as is on Packagist), naming
  Magento 2 in both languages. No code change.

## [1.0.0] — 2026-10-01

First public release.

### Added
- “Login as Customer” button label passed through `__()`.
- Media gallery: “Manage Gallery” and “Media Gallery” passed through `$t()`. Repairs the
  “Delete Images” mode in any translated admin (the page title was compared to the English text;
  “Media Gallery” is already translated by community language packs, so the slide panel opened
  from a product page was broken).
- Media gallery: the image deletion confirmation finds the “Used In” section whether its title is
  in English or translated. Before, any translation of “Used In” silently removed the warning
  listing the content that uses the image.

### Compatibility
- No dependency on the fixed modules: a store that removed `Magento_LoginAsCustomerAdminUi` or
  `Magento_MediaGalleryUi` (Composer `replace`) still compiles — a plugin on an absent class is
  ignored by `setup:di:compile` (checked on 2.4.8-p5), and the RequireJS mixin only applies when
  its target module is loaded.
