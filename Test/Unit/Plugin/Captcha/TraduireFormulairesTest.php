<?php
/**
 * maxcode/module-translation-fixes — MIT, Copyright (c) 2026 eBusiness360 – Maxime LESGUILLIER.
 */
declare(strict_types=1);

namespace Maxcode\TranslationFixes\Test\Unit\Plugin\Captcha;

use Magento\Framework\Phrase;
use Magento\Framework\Phrase\RendererInterface;
use Maxcode\TranslationFixes\Plugin\Captcha\TraduireFormulaires;
use Maxcode\TranslationFixes\Test\Unit\Plugin\TraductionFactice;
use PHPUnit\Framework\TestCase;

final class TraduireFormulairesTest extends TestCase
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
        $r = (new TraduireFormulaires())->afterToOptionArray(new \stdClass(), [
            ['label' => 'Create user', 'value' => 'user_create'],
            ['label' => 'Forgot password', 'value' => 'user_forgotpassword'],
        ]);

        self::assertSame([
            ['label' => 'fr:Create user', 'value' => 'user_create'],
            ['label' => 'fr:Forgot password', 'value' => 'user_forgotpassword'],
        ], $r);
    }

    public function testUneListeVideResteVide(): void
    {
        self::assertSame([], (new TraduireFormulaires())->afterToOptionArray(new \stdClass(), []));
    }
}
