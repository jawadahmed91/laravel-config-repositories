<?php

declare(strict_types=1);

namespace LaravelExamples\ConfigRepositories;

use Illuminate\Config\Repository;
use InvalidArgumentException;

final class ImportSettings
{
    public function __construct(private readonly Repository $config)
    {
    }

    public function batchSize(): int
    {
        $size = $this->config->integer('imports.batch_size', 200);

        if ($size < 1 || $size > 1000) {
            throw new InvalidArgumentException('Import batch size must be 1 to 1000.');
        }

        return $size;
    }
}
