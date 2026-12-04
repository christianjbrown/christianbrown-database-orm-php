<?php

declare(strict_types=1);

namespace ChristianBrown\Database\Tests\Entity;

use ChristianBrown\Database\Entity\SmartThingsSensor;
use DateTimeImmutable;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(SmartThingsSensor::class)]
final class SmartThingsSensorTest extends TestCase
{
    public function testStartsEmptyAndKeepsWhatIsSet(): void
    {
        $sensor = new SmartThingsSensor();

        self::assertNull($sensor->getDeviceId());
        self::assertNull($sensor->getLabel());
        self::assertNull($sensor->getRoom());
        self::assertNull($sensor->getTemperature());
        self::assertNull($sensor->getTemperatureAt());
        self::assertNull($sensor->getHumidity());
        self::assertNull($sensor->getHumidityAt());

        $temperatureAt = new DateTimeImmutable('2026-07-22 14:00:00');
        $humidityAt = new DateTimeImmutable('2026-07-22 13:30:00');
        $sensor->setDeviceId('sensor-1')
            ->setLabel('Sample sensor')
            ->setRoom('Sample room')
            ->setTemperature(20.5)
            ->setTemperatureAt($temperatureAt)
            ->setHumidity(48.25)
            ->setHumidityAt($humidityAt);

        self::assertSame('sensor-1', $sensor->getDeviceId());
        self::assertSame('Sample sensor', $sensor->getLabel());
        self::assertSame('Sample room', $sensor->getRoom());
        self::assertSame(20.5, $sensor->getTemperature());
        self::assertSame($temperatureAt, $sensor->getTemperatureAt());
        self::assertSame(48.25, $sensor->getHumidity());
        self::assertSame($humidityAt, $sensor->getHumidityAt());
    }
}
