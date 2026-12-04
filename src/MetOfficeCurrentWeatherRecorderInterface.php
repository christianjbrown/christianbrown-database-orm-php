<?php

declare(strict_types=1);

namespace ChristianBrown\Database;

use DateTimeImmutable;

interface MetOfficeCurrentWeatherRecorderInterface
{
    /**
     * @param array<string, mixed> $payload
     */
    public function record(array $payload, DateTimeImmutable $recordedAt): void;
}
