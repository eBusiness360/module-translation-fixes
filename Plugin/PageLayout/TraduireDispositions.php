<?php
/**
 * maxcode/module-translation-fixes — MIT, Copyright (c) 2026 eBusiness360 – Maxime LESGUILLIER.
 */
declare(strict_types=1);

namespace Maxcode\TranslationFixes\Plugin\PageLayout;

use Magento\Framework\Phrase;

/**
 * Dispositions de page (« 1 column », « 2 columns with right bar », « Page -- Full Width »…) :
 * leurs libelles sont declares translate="true" dans les layouts.xml, mais la configuration les
 * rend bruts et plusieurs listes les affichent tels quels (filtre « Layout » de la grille des
 * pages CMS, dispositions par defaut de la configuration). On les traduit a la source.
 *
 * Plugin sur Magento\Framework\View\PageLayout\Config::getPageLayouts(), appele aussi par
 * getOptions() et toOptionArray().
 */
final class TraduireDispositions
{
    /**
     * @param array<string, mixed> $result identifiant de disposition => libelle
     * @return array<string, mixed>
     */
    public function afterGetPageLayouts(object $subject, array $result): array
    {
        foreach ($result as $code => $libelle) {
            if (is_string($libelle) && $libelle !== '') {
                $result[$code] = (string) new Phrase($libelle);
            }
        }

        return $result;
    }
}
