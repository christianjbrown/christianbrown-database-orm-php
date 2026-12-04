<?php

declare(strict_types=1);

namespace ChristianBrown\Database\Entity;

use DateTimeImmutable;

/**
 * The current Met Office weather, as the poller last fetched it: the finished
 * response the page shows, and when it was fetched. There is only ever one row.
 */
interface MetOfficeCurrentWeatherInterface
{
    /**
     * The id of the one row the table holds.
     */
    public const int ROW_ID = 1;

    public function getId(): int;

    /**
     * @return null|array<string, mixed>
     */
    public function getPayload(): ?array;

    public function getRecordedAt(): ?DateTimeImmutable;

    /**
     * @param null|array<string, mixed> $payload
     */
    public function setPayload(?array $payload): self;

    public function setRecordedAt(?DateTimeImmutable $recordedAt): self;
}
