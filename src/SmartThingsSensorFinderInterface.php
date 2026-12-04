<?php

declare(strict_types=1);

namespace ChristianBrown\Database;

use ChristianBrown\Database\Entity\SmartThingsSensorInterface;

interface SmartThingsSensorFinderInterface
{
    public function find(string $deviceId): ?SmartThingsSensorInterface;
}
