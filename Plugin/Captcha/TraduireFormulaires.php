<?php
/**
 * maxcode/module-translation-fixes — MIT, Copyright (c) 2026 eBusiness360 – Maxime LESGUILLIER.
 */
declare(strict_types=1);

namespace Maxcode\TranslationFixes\Plugin\Captcha;

use Magento\Framework\Phrase;

/**
 * Listes « Forms » du CAPTCHA (Configuration > Clients > CAPTCHA, et Avance > Admin > CAPTCHA) :
 * Magento les remplit avec les libelles bruts du config.xml (« Create user », « Forgot password »,
 * « Checkout/Placing Order »…), sans __(). On les traduit.
 *
 * Plugin sur Magento\Captcha\Model\Config\Form\AbstractForm::toOptionArray(), herite par les
 * sources Frontend et Backend.
 */
final class TraduireFormulaires
{
    /**
     * @param array<int, array<string, mixed>> $result
     * @return array<int, array<string, mixed>>
     */
    public function afterToOptionArray(object $subject, array $result): array
    {
        foreach ($result as $i => $option) {
            if (is_array($option) && isset($option['label']) && is_string($option['label']) && $option['label'] !== '') {
                $result[$i]['label'] = (string) new Phrase($option['label']);
            }
        }

        return $result;
    }
}
