<?php

declare(strict_types=1);

namespace ChristianBrown\Database\Tests;

use ChristianBrown\Database\Entity\SmartThingsSensor;
use ChristianBrown\Database\SmartThingsSensorReader;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(SmartThingsSensorReader::class)]
final class SmartThingsSensorReaderTest extends TestCase
{
    public function testFindLooksTheSensorUpByDeviceId(): void
    {
        $sensor = new SmartThingsSensor();
        $entityManager = self::createMock(EntityManagerInterface::class);
        $entityManager->expects(self::once())
            ->method('find')
            ->with(SmartThingsSensor::class, 'sensor-1')
            ->willReturn($sensor);

        self::assertSame($sensor, (new SmartThingsSensorReader($entityManager))->find('sensor-1'));
    }

    public function testListAllReturnsEverySensorByDeviceId(): void
    {
        $sensors = [new SmartThingsSensor(), new SmartThingsSensor()];
        $repository = self::createMock(EntityRepository::class);
        $repository->expects(self::once())
            ->method('findBy')
            ->with([], ['deviceId' => 'ASC'])
            ->willReturn($sensors);
        $entityManager = self::createStub(EntityManagerInterface::class);
        $entityManager->method('getRepository')->willReturn($repository);

        self::assertSame($sensors, (new SmartThingsSensorReader($entityManager))->listAll());
    }
}
