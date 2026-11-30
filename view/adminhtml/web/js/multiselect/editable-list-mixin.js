/**
 * maxcode/module-translation-fixes — MIT, Copyright (c) 2026 eBusiness360 – Maxime LESGUILLIER.
 *
 * jquery/editableMultiselect/js/jquery.multiselect.js (liste modifiable des taux d'une regle
 * de taxe) ecrit ses textes en dur dans ses gabarits : « Add » (bouton de validation),
 * « Edit » et « Delete » (actions de chaque ligne), plus trois options par defaut
 * (« Add new value », « Cancel », « Enter new option »). On les fait passer par $t() ;
 * une valeur fournie par l'appelant est respectee.
 *
 * Deux textes voisins sont traites ici aussi, faute de mieux : le compteur « 0 selected » que
 * mage/multiselect.js insere (mage/multiselect.html, HTML brut) et « Click to edit » des options
 * par defaut de jquery.editable. Un mixin sur mage/multiselect n'est jamais applique : la page
 * de regle de taxe le charge par un require en ligne qui echappe au mecanisme des mixins.
 */
define([
    'jquery',
    'mage/translate'
], function ($, $t) {
    'use strict';

    /**
     * @param {String} texte
     * @return {String}
     */
    function attribut(texte) {
        return String(texte).replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;');
    }

    /**
     * Options par defaut de jquery.editable, si le plugin est charge.
     */
    function traduireEditable() {
        var d = $.fn.editable && $.fn.editable.defaults;

        if (!d) {
            return;
        }

        if (d.tooltip === 'Click to edit') {
            d.tooltip = $t('Click to edit');
        }

        if (d.placeholder === 'Click to edit') {
            d.placeholder = $t('Click to edit');
        }
    }

    /**
     * Compteur « N selected » de mage/multiselect, insere par son _init(), qui suit
     * immediatement l'appel a $.fn.multiselect : on passe apres lui.
     *
     * @param {String} conteneur - selecteur de la liste (option mselectContainer)
     */
    function traduireCompteur(conteneur) {
        setTimeout(function () {
            $(conteneur).find('.admin__action-multiselect-search-count').contents()
                .filter(function () {
                    return this.nodeType === 3 && $.trim(this.nodeValue) === 'selected';
                })
                .each(function () {
                    this.nodeValue = ' ' + $t('selected');
                });
        }, 0);
    }

    return function (target) {
        var origine = $.fn.multiselect;

        if (typeof origine !== 'function' || origine.maxcodeTraduit) {
            return target;
        }

        /**
         * @param {Object} [opts]
         * @return {jQuery}
         */
        $.fn.multiselect = function (opts) {
            var o = $.extend({}, opts || {}),
                modifier = attribut($t('Edit')),
                supprimer = attribut($t('Delete'));

            if (o.addText === undefined) {
                o.addText = $t('Add new value');
            }

            if (o.cancelText === undefined) {
                o.cancelText = $t('Cancel');
            }

            if (o.inputTitle === undefined) {
                o.inputTitle = $t('Enter new option');
            }

            o.item = (o.item || '<div  class="%mselectListItemClass% %mselectDisabledClass% %iseditable% ' +
                '%isremovable%"><label><input type="checkbox" class="%mselectCheckedClass%" value="%value%" ' +
                '%checked% %disabled% /><span>%label%</span></label>' +
                '<span class="mselect-edit" title="Edit">Edit</span>' +
                '<span class="mselect-delete" title="Delete">Delete</span> ' +
                '</div>')
                .replace('title="Edit">Edit<', 'title="' + modifier + '">' + modifier + '<')
                .replace('title="Delete">Delete<', 'title="' + supprimer + '">' + supprimer + '<');

            if (o.layout) {
                o.layout = o.layout.replace('title="Add"', 'title="' + attribut($t('Add')) + '"');
            } else {
                o.layout = '<section class="block %mselectListClass%">' +
                    '<div class="block-content"><div class="%mselectItemsWrapperClass%">' +
                    '%items%' +
                    '</div></div>' +
                    '<footer class="block-footer">' +
                    '<span class="action-add %mselectButtonAddClass%">%addText%</span>' +
                    '</footer>' +
                    '<div class="%mselectInputContainerClass%">' +
                    '<input type="text" class="%mselectInputClass%" title="%inputTitle%"/>' +
                    '<span class="%mselectButtonCancelClass%" title="%cancelText%"></span>' +
                    '<span class="%mselectButtonSaveClass%" title="' + attribut($t('Add')) + '"></span>' +
                    '</div>' +
                    '</section>';
            }

            traduireEditable();

            if (o.mselectContainer) {
                traduireCompteur(o.mselectContainer);
            }

            return origine.call(this, o);
        };
        $.fn.multiselect.maxcodeTraduit = true;

        return target;
    };
});
