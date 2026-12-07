<?php
/**
 * maxcode/module-translation-fixes — MIT, Copyright (c) 2026 eBusiness360 – Maxime LESGUILLIER.
 */
declare(strict_types=1);

namespace Maxcode\TranslationFixes\Test\Unit\Plugin\Sales;

use Magento\Framework\Phrase;
use Maxcode\TranslationFixes\Plugin\Sales\TraduireCommentaireCommandeAdmin;
use Maxcode\TranslationFixes\Test\Unit\Plugin\TraductionFactice;
use PHPUnit\Framework\TestCase;

final class TraduireCommentaireCommandeAdminTest extends TestCase
{
    private ?\Magento\Framework\Phrase\RendererInterface $rendererAvant = null;

    protected function setUp(): void
    {
        $this->rendererAvant = Phrase::getRenderer();
        Phrase::setRenderer(new TraductionFactice());
    }

    protected function tearDown(): void
    {
        Phrase::setRenderer($this->rendererAvant);
    }

    public function testLeLibelleDuBoEstTraduit(): void
    {
        self::assertSame(
            'fr:Order Placed by Store Administrator',
            (new TraduireCommentaireCommandeAdmin())->afterGetComment(new \stdClass(), 'Order Placed by Store Administrator')
        );
    }

    public function testUnAutreCommentaireNestPasTraduit(): void
    {
        $plugin = new TraduireCommentaireCommandeAdmin();
        self::assertSame('Colis remis au transporteur', $plugin->afterGetComment(new \stdClass(), 'Colis remis au transporteur'));
        self::assertSame(
            'Order Placed by Jean Dupont using Admin Panel',
            $plugin->afterGetComment(new \stdClass(), 'Order Placed by Jean Dupont using Admin Panel')
        );
        self::assertNull($plugin->afterGetComment(new \stdClass(), null));
    }
}
