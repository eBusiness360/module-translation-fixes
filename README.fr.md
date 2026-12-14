<div align="center">

[English](README.md) · **Français**

# Maxcode Translation Fixes pour Magento 2

**Rend traduisibles les chaînes que Magento oublie de traduire. Aucune traduction incluse, fonctionne avec toutes les langues.**

![Licence : MIT](https://img.shields.io/badge/licence-MIT-1E4FA3)
![Magento 2.4](https://img.shields.io/badge/Magento-2.4.x-F26322)
![PHP 8.1+](https://img.shields.io/badge/PHP-8.1%2B-777BB4)
![Packagist](https://img.shields.io/packagist/v/maxcode/module-translation-fixes?color=0F1E4D)

</div>

## Ce que fait le module

Rend traduisibles des chaînes que Magento affiche sans les faire passer par `__()` ou `$t()`.
**Il ne contient aucune traduction et fonctionne pour toutes les langues** : les traductions viennent de votre
pack de langue (pour le français, [`maxcode/language-fr_fr`](https://github.com/eBusiness360/language-fr_fr)).

| Correctif | Chaînes rendues traduisibles |
|---|---|
| Bouton « Login as Customer » (pages client et commande) | `Login as Customer` |
| Galerie multimédia de l'administration | `Manage Gallery`, `Media Gallery` (répare aussi le mode « Delete Images » une fois ces chaînes traduites) |
| Confirmation de suppression d'image | `Used In` (l'avertissement « utilisée dans les contenus suivants » survit à sa traduction) |
| Grilles de l'administration : barre des filtres actifs, sélecteur d'attributs de la fiche produit | `Active filters:`, `Selected Attributes:` (leurs gabarits échappent les deux-points, le dictionnaire JavaScript ne les trouvait jamais) |
| Pagination de toutes les grilles de l'administration | `of %1` (« of 980 » à côté du numéro de page) |
| Confirmation des actions de masse de toutes les grilles de l'administration | `(%1 record)`, `(%1 records)` (« (1 record) » après la question) |
| Produit configurable, matrice des variantes | `Choose a different Product` |
| Réglage « Startup Page » | tous les titres du menu de l'administration de la liste |
| Dispositions de page (filtre de la grille CMS, dispositions par défaut) | `1 column`, `2 columns with right bar`, `Page -- Full Width`… |
| Listes « Forms » du CAPTCHA (clients et administration) | `Create user`, `Forgot password`, `Checkout/Placing Order`… |
| Page des thèmes | titre `Themes` |
| Règle de taxe, liste des taux | `Add`, `Edit`, `Delete`, `Cancel`, `Enter new option`, `Add new value`, `selected`, `Click to edit` |
| Sélecteurs de date | étiquettes masquées `Select month`, `Select year` |
| Historique de commande (compte client, page commande du BO) | `Order Placed by Store Administrator` (commentaire ajouté par Magento à toute commande passée depuis l'administration, enregistré sans traduction ; corrige aussi les commandes passées) |

## Installation

```bash
composer require maxcode/module-translation-fixes
bin/magento setup:upgrade
```

## Changelog

Voir [CHANGELOG.md](CHANGELOG.md).

## Licence

MIT, © 2026 eBusiness360 – Maxime LESGUILLIER. Voir [LICENSE](LICENSE).
