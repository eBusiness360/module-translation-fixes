/**
 * maxcode/module-translation-fixes — MIT, Copyright (c) 2026 eBusiness360 – Maxime LESGUILLIER.
 *
 * Confirmation des actions de masse des grilles du BO. Sans dependance :
 *     node --test Test/Js/massactions-mixin.test.js
 */
'use strict';

const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');

const ADMIN = path.join(__dirname, '../../view/adminhtml');
const MIXIN = 'Maxcode_TranslationFixes/js/grid/massactions-mixin';
const FRANCAIS = {'(%1 record)': '(%1 élément)', '(%1 records)': '(%1 éléments)'};

/**
 * Ouvre la confirmation d'une action de masse et rend ce que la fenetre a recu.
 *
 * @param {Object} selections - ce que rend le fournisseur de selection de la grille
 */
function confirmer(selections) {
    const appel = {callback: () => {}};
    const dependances = {
        'Magento_Ui/js/modal/confirm': (options) => {
            appel.fenetre = options;
        },
        'mage/translate': (phrase) => FRANCAIS[phrase] ?? phrase
    };
    const coeur = {
        extend(surcharges) {
            return Object.assign({}, this, surcharges);
        }
    };
    let mixin;

    vm.runInNewContext(fs.readFileSync(path.join(ADMIN, 'web/js/grid/massactions-mixin.js'), 'utf8'), {
        define: (noms, fabrique) => {
            mixin = fabrique(...noms.map((nom) => dependances[nom]));
        }
    });

    const massactions = mixin(coeur);

    massactions.getSelections = () => selections;
    massactions._confirm({confirm: {title: 'Supprimer', message: 'Supprimer les lignes ?'}}, appel.callback);

    return appel;
}

test('une ligne : « (1 élément) » au lieu de « (1 record) »', () => {
    assert.equal(confirmer({total: 1}).fenetre.content, 'Supprimer les lignes ? (1 élément)');
});

test('plusieurs lignes : « (3 éléments) »', () => {
    assert.equal(confirmer({total: 3}).fenetre.content, 'Supprimer les lignes ? (3 éléments)');
});

test('showTotalRecords à true : le nombre est affiché', () => {
    assert.equal(
        confirmer({total: 2, showTotalRecords: true}).fenetre.content,
        'Supprimer les lignes ? (2 éléments)'
    );
});

test('showTotalRecords à false : pas de nombre', () => {
    assert.equal(confirmer({total: 2, showTotalRecords: false}).fenetre.content, 'Supprimer les lignes ?');
});

test('le titre et l’action confirmée restent ceux de la grille', () => {
    const appel = confirmer({total: 1});

    assert.equal(appel.fenetre.title, 'Supprimer');
    assert.equal(appel.fenetre.actions.confirm, appel.callback);
});

test('le mixin est branché sur les actions de masse du cœur (tree-massactions en hérite)', () => {
    const contexte = {};

    vm.runInNewContext(fs.readFileSync(path.join(ADMIN, 'requirejs-config.js'), 'utf8'), contexte);

    assert.equal(contexte.config.config.mixins['Magento_Ui/js/grid/massactions']?.[MIXIN], true);
});
