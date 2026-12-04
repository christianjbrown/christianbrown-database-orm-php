<?php

declare(strict_types=1);

namespace ChristianBrown\Database\Entity;

use DateTimeImmutable;

/**
 * The latest temperature and humidity one SmartThings sensor reported, and when
 * it reported each. One row per sensor, overwritten as new readings arrive.
 */
interface SmartThingsSensorInterface
{
    public function getDeviceId(): ?string;

    public function getHumidity(): ?float;

    public function getHumidityAt(): ?DateTimeImmutable;

    public function getLabel(): ?string;

    public function getRoom(): ?string;

    public function getTemperature(): ?float;

    public function getTemperatureAt(): ?DateTimeImmutable;

    public function setDeviceId(?string $deviceId): self;

    public function setHumidity(?float $humidity): self;

    public function setHumidityAt(?DateTimeImmutable $humidityAt): self;

    public function setLabel(?string $label): self;

    public function setRoom(?string $room): self;

    public function setTemperature(?float $temperature): self;

    public function setTemperatureAt(?DateTimeImmutable $temperatureAt): self;
}
