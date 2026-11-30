/**
 * maxcode/module-translation-fixes — MIT, Copyright (c) 2026 eBusiness360 – Maxime LESGUILLIER.
 *
 * Le calendrier de l'administration (Magento_Backend::page/js/calendar.phtml) traduit les mois,
 * les jours et les boutons du datepicker de jQuery UI, mais pas les deux etiquettes invisibles
 * de ses listes deroulantes : « Select month » et « Select year » restent en anglais pour les
 * lecteurs d'ecran. On les ajoute a $.calendarConfig, que mage/calendar fusionne dans les
 * options de chaque calendrier.
 */
define([
    'jquery',
    'mage/translate'
], function ($, $t) {
    'use strict';

    return function (calendar) {
        $.extend(true, $, {
            calendarConfig: {
                selectMonthLabel: $t('Select month'),
                selectYearLabel: $t('Select year')
            }
        });

        return calendar;
    };
});
