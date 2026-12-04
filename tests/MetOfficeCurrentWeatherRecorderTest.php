<?php

declare(strict_types=1);

namespace ChristianBrown\Database\Tests;

use ChristianBrown\Database\Entity\MetOfficeCurrentWeather;
use ChristianBrown\Database\Entity\MetOfficeCurrentWeatherInterface;
use ChristianBrown\Database\MetOfficeCurrentWeatherRecorder;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(MetOfficeCurrentWeatherRecorder::class)]
#[UsesClass(MetOfficeCurrentWeather::class)]
final class MetOfficeCurrentWeatherRecorderTest extends TestCase
{
    private const array PAYLOAD = ['temperature' => 18.5, 'humidity' => 72.0];

    public function testRecordCreatesTheRowWhenThereIsNone(): void
    {
        $recordedAt = new DateTimeImmutable('2026-07-22 14:00:00');
        $persisted = null;
        $entityManager = self::createMock(EntityManagerInterface::class);
        $entityManager->expects(self::once())
            ->method('find')
            ->with(MetOfficeCurrentWeather::class, MetOfficeCurrentWeatherInterface::ROW_ID)
            ->willReturn(null);
        $entityManager->expects(self::once())
            ->method('persist')
            ->willReturnCallback(static function (object $row) use (&$persisted): void {
                $persisted = $row;
            });
        $entityManager->expects(self::once())->method('flush');

        (new MetOfficeCurrentWeatherRecorder($entityManager))->record(self::PAYLOAD, $recordedAt);

        self::assertInstanceOf(MetOfficeCurrentWeather::class, $persisted);
        self::assertSame(self::PAYLOAD, $persisted->getPayload());
        self::assertSame($recordedAt, $persisted->getRecordedAt());
    }

    public function testRecordOverwritesTheRowThatIsThere(): void
    {
        $existing = (new MetOfficeCurrentWeather())
            ->setPayload(['temperature' => 3.0])
            ->setRecordedAt(new DateTimeImmutable('2026-07-22 13:00:00'));
        $recordedAt = new DateTimeImmutable('2026-07-22 14:00:00');
        $entityManager = self::createMock(EntityManagerInterface::class);
        $entityManager->expects(self::once())->method('find')->willReturn($existing);
        $entityManager->expects(self::once())->method('persist')->with($existing);
        $entityManager->expects(self::once())->method('flush');

        (new MetOfficeCurrentWeatherRecorder($entityManager))->record(self::PAYLOAD, $recordedAt);

        self::assertSame(self::PAYLOAD, $existing->getPayload());
        self::assertSame($recordedAt, $existing->getRecordedAt());
    }
}
