<?php
/**
 * maxcode/module-translation-fixes — MIT, Copyright (c) 2026 eBusiness360 – Maxime LESGUILLIER.
 */
declare(strict_types=1);

namespace Maxcode\TranslationFixes\Test\Unit\Plugin\Theme;

use Magento\Framework\Phrase;
use Maxcode\TranslationFixes\Plugin\Theme\TraduireTitrePage;
use PHPUnit\Framework\TestCase;

final class TraduireTitrePageTest extends TestCase
{
    public function testUnTitreEnDurConnuDevientUnePhrase(): void
    {
        [$titre] = (new TraduireTitrePage())->beforeSetPageTitle(new \stdClass(), 'Themes');

        self::assertInstanceOf(Phrase::class, $titre);
        self::assertSame('Themes', $titre->getText());
    }

    public function testLesAutresTitresPassentTelsQuels(): void
    {
        $phrase = new Phrase('Orders');
        $plugin = new TraduireTitrePage();

        self::assertSame(['Chaise de jardin'], $plugin->beforeSetPageTitle(new \stdClass(), 'Chaise de jardin'));
        self::assertSame([$phrase], $plugin->beforeSetPageTitle(new \stdClass(), $phrase));
        self::assertSame([null], $plugin->beforeSetPageTitle(new \stdClass(), null));
    }
}
