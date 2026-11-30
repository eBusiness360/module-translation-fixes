<?php
/**
 * maxcode/module-translation-fixes — MIT, Copyright (c) 2026 eBusiness360 – Maxime LESGUILLIER.
 */
declare(strict_types=1);

namespace Maxcode\TranslationFixes\Plugin\Theme;

use Magento\Framework\Phrase;

/**
 * Titres de page que des controleurs du coeur posent sans __() : ex. « Themes »
 * (Contenu > Design > Themes, setPageTitle('Themes')). Seuls les titres connus sont touches :
 * un titre deja traduit, ou issu d'une donnee (nom de produit, de page…), passe tel quel.
 *
 * Plugin sur Magento\Theme\Block\Html\Title::setPageTitle(), declare pour l'administration.
 */
final class TraduireTitrePage
{
    private const TITRES_EN_DUR = ['Themes'];

    /**
     * @param mixed $pageTitle
     * @return array<int, mixed>
     */
    public function beforeSetPageTitle(object $subject, $pageTitle): array
    {
        if (is_string($pageTitle) && in_array($pageTitle, self::TITRES_EN_DUR, true)) {
            return [new Phrase($pageTitle)];
        }

        return [$pageTitle];
    }
}
