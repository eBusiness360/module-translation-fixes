<?php
/**
 * maxcode/module-translation-fixes — MIT, Copyright (c) 2026 eBusiness360 – Maxime LESGUILLIER.
 */
declare(strict_types=1);

namespace Maxcode\TranslationFixes\Plugin\Config;

use Magento\Framework\Phrase;

/**
 * Liste « Startup Page » (Configuration > Avance > Admin) : Magento la construit a partir du menu
 * de l'administration, mais prend le titre brut de chaque entree (Menu\Item::getTitle() ne le
 * traduit pas, c'est le rendu du menu qui le fait). Toute la liste reste en anglais. On traduit
 * chaque titre en gardant son retrait (espaces insecables selon la profondeur).
 *
 * Plugin sur Magento\Config\Model\Config\Source\Admin\Page::toOptionArray().
 */
final class TraduirePageDemarrage
{
    private const RETRAIT = "\u{00A0}";

    /**
     * @param array<int, array<string, mixed>> $result
     * @return array<int, array<string, mixed>>
     */
    public function afterToOptionArray(object $subject, array $result): array
    {
        return $this->traduire($result);
    }

    /**
     * @param array<int|string, mixed> $options
     * @return array<int|string, mixed>
     */
    private function traduire(array $options): array
    {
        foreach ($options as $i => $option) {
            if (!is_array($option)) {
                continue;
            }
            if (isset($option['label']) && is_string($option['label'])) {
                $options[$i]['label'] = $this->traduireLibelle($option['label']);
            }
            if (isset($option['value']) && is_array($option['value'])) {
                $options[$i]['value'] = $this->traduire($option['value']);
            }
        }

        return $options;
    }

    private function traduireLibelle(string $libelle): string
    {
        $titre = ltrim($libelle, self::RETRAIT);
        if ($titre === '') {
            return $libelle;
        }

        return substr($libelle, 0, strlen($libelle) - strlen($titre)) . (string) new Phrase($titre);
    }
}
