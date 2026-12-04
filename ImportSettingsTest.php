<?php

declare(strict_types=1);

namespace LaravelExamples\ConfigRepositories\Tests;

use LaravelExamples\ConfigRepositories\ImportSettings;
use Illuminate\Config\Repository;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class ImportSettingsTest extends TestCase
{
    public function test_reads_configured_size_and_default(): void
    {
        self::assertSame(350, (new ImportSettings(new Repository(['imports' => ['batch_size' => 350]])))->batchSize());
        self::assertSame(200, (new ImportSettings(new Repository()))->batchSize());
    }

    public function test_rejects_an_out_of_range_size(): void
    {
        $this->expectException(InvalidArgumentException::class);
        (new ImportSettings(new Repository(['imports' => ['batch_size' => 1001]])))->batchSize();
    }
}
