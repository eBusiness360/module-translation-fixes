<?php
/**
 * maxcode/module-translation-fixes — MIT, Copyright (c) 2026 eBusiness360 – Maxime LESGUILLIER.
 */
declare(strict_types=1);

namespace Maxcode\TranslationFixes\Test\Unit\Plugin\Config;

use Magento\Framework\Phrase;
use Magento\Framework\Phrase\RendererInterface;
use Maxcode\TranslationFixes\Plugin\Config\TraduirePageDemarrage;
use Maxcode\TranslationFixes\Test\Unit\Plugin\TraductionFactice;
use PHPUnit\Framework\TestCase;

final class TraduirePageDemarrageTest extends TestCase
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

    public function testLesTitresSontTraduitsEnGardantLeRetrait(): void
    {
        $nb = "\u{00A0}";
        $options = [
            ['label' => 'Dashboard', 'value' => 'Magento_Backend::dashboard'],
            ['label' => 'Sales', 'value' => [
                ['label' => $nb . $nb . $nb . $nb . 'Orders', 'value' => 'Magento_Sales::sales_order'],
            ]],
        ];

        $r = (new TraduirePageDemarrage())->afterToOptionArray(new \stdClass(), $options);

        self::assertSame('fr:Dashboard', $r[0]['label']);
        self::assertSame('Magento_Backend::dashboard', $r[0]['value']);
        self::assertSame('fr:Sales', $r[1]['label']);
        self::assertSame($nb . $nb . $nb . $nb . 'fr:Orders', $r[1]['value'][0]['label']);
        self::assertSame('Magento_Sales::sales_order', $r[1]['value'][0]['value']);
    }

    public function testUnLibelleVideOuAbsentNeChangePas(): void
    {
        $options = [['label' => '', 'value' => 'a'], ['value' => 'b']];

        self::assertSame($options, (new TraduirePageDemarrage())->afterToOptionArray(new \stdClass(), $options));
    }
}
