# Changelog — maxcode/module-translation-fixes

## [1.4.0] - 2026-12-14 — « (1 record) » des actions de masse

### Corrigé
- Grilles de l'administration : la confirmation de toute action de masse (« Supprimer », « Désactiver »…)
  finissait par « (1 record) » ou « (3 records) ». `Magento_Ui/js/grid/massactions` écrit ce texte en dur,
  sans `$t()`. Un mixin reprend sa méthode `_confirm` avec les phrases `(%1 record)` et `(%1 records)` ;
  `tree-massactions` en hérite. `showTotalRecords` est respecté comme dans Magento. La traduction vient du
  pack de langue (`maxcode/language-fr_fr` ≥ 2.1.4 : « (1 élément) », « (3 éléments) »).
- Déploiement : redéployer les fichiers statiques de l'administration.

## [1.3.0] - 2026-12-10 — Libellé du champ dans les erreurs d'adresse

### Corrigé
- Carnet d'adresses, BO, API : les erreurs « champ requis » des validateurs d'adresse du cœur
  (`Validator\General`, `Validator\Country`) affichaient le code de l'attribut (« "street" is required »,
  « city », « telephone », « postcode », « countryId »…). Le gabarit est traduit avant l'insertion du code :
  aucun CSV ne pouvait traduire le nom du champ. Un plugin sur `Address\CompositeValidator::validate()`
  remplace le code par le libellé de l'attribut d'adresse client (libellé de la boutique, sinon libellé par
  défaut), passé par `__()` pour que les packs de langue le traduisent. Un code inconnu reste tel quel.
- Déploiement : nouveau plugin, vider tout le cache (`cache:flush`) pour qu'il soit pris en compte.

## [1.2.0] - 2026-12-07 — Commentaire « Order Placed by Store Administrator »

### Corrigé
- Historique de commande (compte client et page commande du BO) : le commentaire « Order Placed by Store
  Administrator », ajouté par `Magento_LoginAsCustomerSales` à toute commande passée depuis l'administration
  (ou via « Login as Customer ») et visible du client, restait en anglais. Il est enregistré sans `__()` et
  les gabarits l'affichent tel quel. Un plugin sur `Order\Status\History::getComment()`, déclaré en zones
  frontend et adminhtml seulement, traduit ce libellé exact à l'affichage : les commandes déjà passées sont
  corrigées aussi, la base n'est pas modifiée, l'API et les exports gardent la valeur stockée.

## [1.1.1] - 2026-12-02 — Maxcode Core installé avec le module

### Modifié
- `maxcode/module-core` (^1.0.11) est requis par composer et `Maxcode_Core` figure dans la `sequence` du module : Maxcode Core est toujours installé avec lui.

## [1.1.0] — 2026-11-30

### Fixed
- Admin grids: “Active filters:” (bar of the active filters, e.g. the order grid) and “Selected
  Attributes:” (attribute picker of the product form) stayed in English whatever the language pack.
  Their Knockout templates escape the colon (`translate="'Active filters\\:'"`): Magento builds the
  JavaScript dictionary (`js-translation.json`) from the raw file text, backslash included, while the
  page looks the phrase up without it, so the translation never matched. A JavaScript file, never
  loaded, now lists both phrases without the backslash so that the dictionary includes them.
- Grid pagination: “of 980” next to the page number is hard-coded in `Magento_Ui`'s
  `grid/paging/paging.html`. A copy of the template, swapped in through the RequireJS `map`, passes
  it through `$t('of %1')`.
- Configurable product, variations matrix: “Choose a different Product” is raw text in
  `actions-list.html`. Same treatment: a copy swapped in through the RequireJS `map`.
- Configuration > Advanced > Admin, “Startup Page”: the whole list showed the raw menu titles.
  They are now translated, indentation kept.
- Page layouts (“1 column”, “2 columns with right bar”, “Page -- Full Width”…) in the CMS page
  grid filter and the default layout settings: declared translatable in `layouts.xml` but returned
  raw by the page layout configuration. Translated at the source.
- CAPTCHA “Forms” lists (customer and admin): Magento fills them with the raw `config.xml` labels.
  Translated.
- “Themes” page title (Content > Design > Themes), set without `__()`.
- Tax rule, editable list of tax rates: “Add”, “Edit”, “Delete”, “Cancel”, “Enter new option”,
  “Add new value”, the “0 selected” counter and “Click to edit” were hard-coded in the jQuery
  plugins of `lib/web`. Passed through `$t()`.
- Date pickers: the hidden labels “Select month” and “Select year” (screen readers) added to the
  admin calendar configuration, translated.

Requires a static content deployment. The translations come from the language pack
(`maxcode/language-fr_fr` 2.0.4 or later for French).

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
