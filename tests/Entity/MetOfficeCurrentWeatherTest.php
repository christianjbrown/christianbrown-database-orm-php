<?php

declare(strict_types=1);

namespace ChristianBrown\Database\Tests\Entity;

use ChristianBrown\Database\Entity\MetOfficeCurrentWeather;
use ChristianBrown\Database\Entity\MetOfficeCurrentWeatherInterface;
use DateTimeImmutable;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(MetOfficeCurrentWeather::class)]
final class MetOfficeCurrentWeatherTest extends TestCase
{
    public function testStartsAsTheOneRowAndKeepsWhatIsSet(): void
    {
        $weather = new MetOfficeCurrentWeather();

        self::assertSame(MetOfficeCurrentWeatherInterface::ROW_ID, $weather->getId());
        self::assertNull($weather->getPayload());
        self::assertNull($weather->getRecordedAt());

        $recordedAt = new DateTimeImmutable('2026-07-22 14:00:00');
        $weather->setPayload(['temperature' => 18.5])->setRecordedAt($recordedAt);

        self::assertSame(['temperature' => 18.5], $weather->getPayload());
        self::assertSame($recordedAt, $weather->getRecordedAt());
    }
}
