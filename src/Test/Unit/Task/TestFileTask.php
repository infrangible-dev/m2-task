<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\Task\Test\Unit\Task;

use Exception;
use Infrangible\Task\Task\File;

/**
 * A file task for the tests with a fixed list of files and the result of each import.
 */
class TestFileTask extends File
{
    /**
     * @var array
     * @phpstan-var array<string, bool> the result of the import per file
     */
    public array $fileResults = [];

    /**
     * Returns the files of the test.
     *
     * @param bool $quiet
     *
     * @return string[]
     */
    protected function determineImportFiles(bool $quiet = true): array
    {
        return array_keys($this->fileResults);
    }

    /**
     * Returns the result of the file.
     *
     * @param string $importFile
     *
     * @return bool
     */
    protected function importFile(string $importFile): bool
    {
        return $this->fileResults[ $importFile ];
    }

    /**
     * Returns the name of the file.
     *
     * @param string $importFileName
     *
     * @return string
     */
    protected function getArchiveFileName(string $importFileName): string
    {
        return $importFileName;
    }

    /**
     * Runs the import of the files.
     *
     * @return bool
     * @throws Exception
     */
    public function runFiles(): bool
    {
        return $this->runTask();
    }
}
