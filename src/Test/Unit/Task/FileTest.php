<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\Task\Test\Unit\Task;

use Exception;
use Infrangible\Core\Helper\Files;
use Infrangible\Core\Helper\Registry;
use Infrangible\SimpleMail\Model\MailFactory;
use Infrangible\Task\Helper\Data;
use Infrangible\Task\Helper\Values;
use Infrangible\Task\Model\ResourceModel\RunFactory as RunResourceFactory;
use Infrangible\Task\Model\RunFactory;
use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\Filesystem\Driver\File as FileDriver;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;

/**
 * Tests the result of a file task from the results of its file imports.
 */
class FileTest extends TestCase
{
    /**
     * @return array<string, array{0: array<string, bool>, 1: bool}>
     */
    public static function provideFileResults(): array
    {
        return [
            'all imported'   => [['a.csv' => true, 'b.csv' => true], true],
            'one with error' => [['a.csv' => true, 'b.csv' => false], false],
            'no files'       => [[], true]
        ];
    }

    /**
     * A file whose import returns false fails the run.
     *
     * @dataProvider provideFileResults
     *
     * @param array<string, bool> $fileResults
     * @param bool $expectedResult
     *
     * @return void
     * @throws Exception
     */
    #[DataProvider('provideFileResults')]
    public function testRunResult(array $fileResults, bool $expectedResult): void
    {
        /** @noinspection PhpDeprecationInspection the registry helper of m2-core works with Magento's registry */
        $task = new TestFileTask(
            new FileDriver(),
            new Registry(new \Magento\Framework\Registry()),
            $this->createStub(Data::class),
            $this->createStub(LoggerInterface::class),
            $this->createStub(DirectoryList::class),
            $this->createStub(RunFactory::class),
            $this->createStub(RunResourceFactory::class),
            $this->createStub(MailFactory::class),
            $this->createStub(Files::class),
            $this->createStub(Values::class)
        );

        $task->fileResults = $fileResults;

        $this->assertSame($expectedResult, $task->runFiles());
    }
}
