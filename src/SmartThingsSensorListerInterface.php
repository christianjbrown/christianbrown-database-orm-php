<?php

declare(strict_types=1);

namespace ChristianBrown\Database;

use ChristianBrown\Database\Entity\SmartThingsSensorInterface;

interface SmartThingsSensorListerInterface
{
    /**
     * @return list<SmartThingsSensorInterface> ordered by device id
     */
    public function listAll(): array;
}
