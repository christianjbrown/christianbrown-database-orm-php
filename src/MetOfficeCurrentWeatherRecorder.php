<?php

declare(strict_types=1);

namespace ChristianBrown\Database;

use ChristianBrown\Database\Entity\MetOfficeCurrentWeather;
use ChristianBrown\Database\Entity\MetOfficeCurrentWeatherInterface;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Overwrites the one current-weather row, creating it the first time. Like the
 * other recorders it does not catch: the caller decides what a failure means.
 */
final class MetOfficeCurrentWeatherRecorder implements MetOfficeCurrentWeatherRecorderInterface
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function record(array $payload, DateTimeImmutable $recordedAt): void
    {
        $row = $this->entityManager->find(MetOfficeCurrentWeather::class, MetOfficeCurrentWeatherInterface::ROW_ID)
        ?? new MetOfficeCurrentWeather();

        $this->entityManager->persist($row->setPayload($payload)->setRecordedAt($recordedAt));
        $this->entityManager->flush();
    }
}
