<?php

declare(strict_types=1);

namespace ChristianBrown\Database;

use ChristianBrown\Database\Entity\SmartThingsSensorInterface;
use Doctrine\ORM\EntityManagerInterface;

use function array_map;

/**
 * Saves the latest readings of a batch of sensors in one flush, inserting new
 * sensors and updating the ones already stored. Like the climate recorder it
 * does not catch: the caller decides what a database failure means.
 */
final class SmartThingsSensorRecorder implements SmartThingsSensorRecorderInterface
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    /**
     * @param list<SmartThingsSensorInterface> $sensors
     */
    public function record(array $sensors): void
    {
        array_map($this->entityManager->persist(...), $sensors);

        $this->entityManager->flush();
    }
}
