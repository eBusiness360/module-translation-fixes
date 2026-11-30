<?php
/**
 * maxcode/module-translation-fixes — MIT, Copyright (c) 2026 eBusiness360 – Maxime LESGUILLIER.
 */
declare(strict_types=1);

namespace Maxcode\TranslationFixes\Test\Unit\Plugin\PageLayout;

use Magento\Framework\Phrase;
use Magento\Framework\Phrase\RendererInterface;
use Maxcode\TranslationFixes\Plugin\PageLayout\TraduireDispositions;
use Maxcode\TranslationFixes\Test\Unit\Plugin\TraductionFactice;
use PHPUnit\Framework\TestCase;

final class TraduireDispositionsTest extends TestCase
{
    private ?RendererInterface $avant = null;

    protected function setUp(): void
    {
        $this->avant = Phrase::getRenderer();
        Phrase::setRenderer(new TraductionFactice());
    }

    protected function tearDown(): void
    {
        if ($this->avant !== null) {
            Phrase::setRenderer($this->avant);
        }
    }

    public function testLesLibellesSontTraduitsEtLesCodesGardes(): void
    {
        $r = (new TraduireDispositions())->afterGetPageLayouts(
            new \stdClass(),
            ['1column' => '1 column', '2columns-right' => '2 columns with right bar']
        );

        self::assertSame(['1column' => 'fr:1 column', '2columns-right' => 'fr:2 columns with right bar'], $r);
    }

    public function testUnLibelleVideNeChangePas(): void
    {
        self::assertSame(['empty' => ''], (new TraduireDispositions())->afterGetPageLayouts(new \stdClass(), ['empty' => '']));
    }
}
