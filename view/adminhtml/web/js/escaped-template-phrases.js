/**
 * maxcode/module-translation-fixes — MIT, Copyright (c) 2026 eBusiness360 – Maxime LESGUILLIER.
 *
 * Deux gabarits Knockout du cœur echappent les deux-points de leur phrase :
 *   Magento_Ui grid/filters/chips.html           translate="'Active filters\\:'"
 *   Magento_Catalog attributes/grid/paging.html  translate="'Selected Attributes\:'"
 * Le dictionnaire JS (js-translation.json) est construit a partir du texte brut
 * des fichiers, antislash compris, alors que la page cherche la phrase sans
 * antislash (« Active filters: ») : la traduction ne correspond jamais et le
 * texte reste en anglais dans toutes les langues.
 *
 * Ce fichier n'est jamais charge. Il sert uniquement a placer les phrases sans
 * antislash sous les yeux du generateur du dictionnaire, qui les traduit alors
 * depuis le pack de langue.
 */
define(['mage/translate'], function ($t) {
    'use strict';

    return [
        $t('Active filters:'),
        $t('Selected Attributes:')
    ];
});
