<?php

declare(strict_types=1);

namespace ChristianBrown\Database\Tests;

use ChristianBrown\Database\Entity\SmartThingsSensor;
use ChristianBrown\Database\Entity\SmartThingsSensorInterface;
use ChristianBrown\Database\SmartThingsSensorRecorder;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

use function count;

#[CoversClass(SmartThingsSensorRecorder::class)]
final class SmartThingsSensorRecorderTest extends TestCase
{
    /**
     * @param list<SmartThingsSensorInterface> $sensors
     */
    #[DataProvider('provideRecordPersistsEverySensorAndFlushesOnceCases')]
    public function testRecordPersistsEverySensorAndFlushesOnce(array $sensors): void
    {
        $persisted = [];
        $entityManager = self::createMock(EntityManagerInterface::class);
        $entityManager->expects(self::exactly(count($sensors)))
            ->method('persist')
            ->willReturnCallback(static function (object $sensor) use (&$persisted): void {
                $persisted[] = $sensor;
            });
        $entityManager->expects(self::once())->method('flush');

        (new SmartThingsSensorRecorder($entityManager))->record($sensors);

        self::assertSame($sensors, $persisted);
    }

    /**
     * @return iterable<string, array{0: list<SmartThingsSensorInterface>}>
     */
    public static function provideRecordPersistsEverySensorAndFlushesOnceCases(): iterable
    {
        yield 'no sensors' => [[]];
        yield 'one sensor' => [[new SmartThingsSensor()]];
        yield 'two sensors' => [[new SmartThingsSensor(), new SmartThingsSensor()]];
    }
}
