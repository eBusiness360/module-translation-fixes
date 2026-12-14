/**
 * maxcode/module-translation-fixes — MIT, Copyright (c) 2026 eBusiness360 – Maxime LESGUILLIER.
 */
var config = {
    map: {
        '*': {
            // Gabarits Knockout du coeur au texte ecrit en dur : remplaces par une copie qui passe par $t().
            // Cles = identifiants demandes par Magento_Ui/js/lib/knockout/template/loader (formatPath).
            'ui/template/grid/paging/paging.html':
                'Maxcode_TranslationFixes/template/grid/paging/paging.html',
            'Magento_ConfigurableProduct/template/components/actions-list.html':
                'Maxcode_TranslationFixes/template/configurable-product/actions-list.html'
        }
    },
    config: {
        mixins: {
            'Magento_MediaGalleryUi/js/grid/massaction/massactionView': {
                'Maxcode_TranslationFixes/js/media-gallery/massaction-view-mixin': true
            },
            'Magento_MediaGalleryUi/js/action/deleteImageWithDetailConfirmation': {
                'Maxcode_TranslationFixes/js/media-gallery/delete-image-confirmation-mixin': true
            },
            'jquery/editableMultiselect/js/jquery.multiselect': {
                'Maxcode_TranslationFixes/js/multiselect/editable-list-mixin': true
            },
            'mage/calendar': {
                'Maxcode_TranslationFixes/js/calendar-mixin': true
            },
            // « (1 record) » ecrit en dur dans la confirmation des actions de masse des grilles.
            'Magento_Ui/js/grid/massactions': {
                'Maxcode_TranslationFixes/js/grid/massactions-mixin': true
            }
        }
    }
};
