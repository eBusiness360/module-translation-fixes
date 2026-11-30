<?php
/**
 * maxcode/module-translation-fixes — MIT, Copyright (c) 2026 eBusiness360 – Maxime LESGUILLIER.
 */
declare(strict_types=1);

namespace Maxcode\TranslationFixes\Test\Unit\Plugin;

use Magento\Framework\Phrase\RendererInterface;

/**
 * « Traduction » de test : prefixe « fr: », pour verifier qu'un texte passe bien par Phrase.
 */
final class TraductionFactice implements RendererInterface
{
    /**
     * @param string[] $source
     * @param array<int|string, mixed> $arguments
     */
    public function render(array $source, array $arguments): string
    {
        return 'fr:' . end($source);
    }
}
