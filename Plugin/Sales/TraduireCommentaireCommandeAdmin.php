<?php
/**
 * maxcode/module-translation-fixes — MIT, Copyright (c) 2026 eBusiness360 – Maxime LESGUILLIER.
 */
declare(strict_types=1);

namespace Maxcode\TranslationFixes\Plugin\Sales;

use Magento\Framework\Phrase;

/**
 * Magento_LoginAsCustomerSales ajoute a toute commande passee depuis le BO (ou
 * via « Login as Customer ») le commentaire « Order Placed by Store
 * Administrator », visible du client. Il est enregistre en anglais, sans
 * __(), et les gabarits de l'historique l'affichent tel quel : aucun CSV ne
 * peut le traduire. On traduit ce libelle exact a l'affichage, ce qui couvre
 * aussi les commandes deja passees, sans toucher a la base.
 *
 * Plugin sur Magento\Sales\Model\Order\Status\History::getComment(), declare
 * en zones frontend et adminhtml seulement (l'API et les exports gardent la
 * valeur stockee).
 */
final class TraduireCommentaireCommandeAdmin
{
    private const LIBELLE = 'Order Placed by Store Administrator';

    public function afterGetComment(object $subject, mixed $result): mixed
    {
        if ($result === self::LIBELLE) {
            return (string) new Phrase(self::LIBELLE);
        }

        return $result;
    }
}
