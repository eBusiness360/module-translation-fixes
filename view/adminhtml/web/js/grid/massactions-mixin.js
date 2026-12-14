/**
 * maxcode/module-translation-fixes — MIT, Copyright (c) 2026 eBusiness360 – Maxime LESGUILLIER.
 *
 * Magento_Ui/js/grid/massactions ajoute « (1 record) » / « (3 records) » a la confirmation de
 * toute action de masse sans passer par $t() : aucun CSV ne pouvait le traduire. On reprend
 * _confirm (Magento 2.4.8) avec les deux phrases traduisibles. tree-massactions, qui etend ce
 * composant, en herite.
 */
define([
    'Magento_Ui/js/modal/confirm',
    'mage/translate'
], function (confirm, $t) {
    'use strict';

    return function (Massactions) {
        return Massactions.extend({
            /**
             * @param {Object} action - Actions' data.
             * @param {Function} callback - Invoked if action is confirmed.
             */
            _confirm: function (action, callback) {
                var data = this.getSelections(),
                    total = data.total ? data.total : 0,
                    message = action.confirm.message,
                    nombre = total > 1 ? $t('(%1 records)') : $t('(%1 record)');

                if (data.showTotalRecords || data.showTotalRecords === undefined) {
                    message += ' ' + nombre.replace('%1', total);
                }

                confirm({
                    title: action.confirm.title,
                    content: message,
                    actions: {
                        confirm: callback
                    }
                });
            }
        });
    };
});
