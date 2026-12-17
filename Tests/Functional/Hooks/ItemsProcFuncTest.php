<?php

declare(strict_types=1);

namespace Extcode\Books\Tests\Functional\Hooks;

/*
 * This file is part of the package extcode/books.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

use Codappix\Typo3PhpDatasets\TestingFramework;
use Extcode\Books\Hooks\ItemsProcFunc;
use Extcode\Books\Utility\TemplateLayout;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Localization\LanguageServiceFactory;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

#[CoversClass(ItemsProcFunc::class)]
#[CoversClass(TemplateLayout::class)]
class ItemsProcFuncTest extends FunctionalTestCase
{
    use TestingFramework;

    protected function setUp(): void
    {
        $this->testExtensionsToLoad[] = 'extcode/books';

        parent::setUp();

        $GLOBALS['LANG'] = GeneralUtility::makeInstance(LanguageServiceFactory::class)->create('default');

        $this->importPHPDataSet(__DIR__ . '/../../Fixtures/PagesDatabase.php');
    }

    #[Test]
    public function userTemplateLayoutAddsTemplateLayoutsRegisteredForBooksPlugin(): void
    {
        $config = self::getItemsProcFuncConfig('Books', 3);

        GeneralUtility::makeInstance(ItemsProcFunc::class)->user_templateLayout($config);

        self::assertSame(
            [
                ['Table', 'table'],
                ['Grid 1', 'grid1'],
                ['Grid 3', 'grid3'],
            ],
            $config['items']
        );
    }

    #[Test]
    public function userTemplateLayoutAddsTemplateLayoutsRegisteredForTeaserBooksPlugin(): void
    {
        $config = self::getItemsProcFuncConfig('TeaserBooks', 3);

        GeneralUtility::makeInstance(ItemsProcFunc::class)->user_templateLayout($config);

        self::assertSame(
            [
                ['Table', 'table'],
                ['Grid 1', 'grid1'],
                ['Grid 3', 'grid3'],
            ],
            $config['items']
        );
    }

    private static function getItemsProcFuncConfig(string $pluginName, int $pid): array
    {
        return [
            'items' => [],
            'config' => [
                'extKey' => 'books',
                'pluginName' => $pluginName,
            ],
            'flexParentDatabaseRow' => [
                'pid' => $pid,
                'colPos' => 0,
            ],
        ];
    }
}
