<?php

declare(strict_types=1);

namespace ChristianBrown\Database;

use ChristianBrown\Database\Entity\SmartThingsSensor;
use ChristianBrown\Database\Entity\SmartThingsSensorInterface;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Reads the latest SmartThings sensor readings: one sensor by its device id, or
 * every sensor at once.
 */
final class SmartThingsSensorReader implements SmartThingsSensorFinderInterface, SmartThingsSensorListerInterface
{
    private const string ORDER_ASCENDING = 'ASC';
    private const string ORDER_FIELD = 'deviceId';
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function find(string $deviceId): ?SmartThingsSensorInterface
    {
        return $this->entityManager->find(SmartThingsSensor::class, $deviceId);
    }

    /**
     * @return list<SmartThingsSensorInterface>
     */
    public function listAll(): array
    {
        return $this->entityManager
            ->getRepository(SmartThingsSensor::class)
            ->findBy([], [self::ORDER_FIELD => self::ORDER_ASCENDING]);
    }
}
