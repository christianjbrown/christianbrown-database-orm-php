<?php

declare(strict_types=1);

namespace ChristianBrown\Database;

use ChristianBrown\Database\Entity\SmartThingsSensorInterface;

interface SmartThingsSensorRecorderInterface
{
    /**
     * @param list<SmartThingsSensorInterface> $sensors
     */
    public function record(array $sensors): void;
}
