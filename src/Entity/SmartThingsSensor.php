<?php

declare(strict_types=1);

namespace ChristianBrown\Database\Entity;

use DateTimeImmutable;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * The latest reading from one SmartThings sensor, keyed by its device id. The
 * readings endpoint overwrites it as the hub forwards new values, and the
 * climate function reads every row to show each room.
 */
#[ORM\Entity]
#[ORM\Table(name: 'smartthings_sensors')]
// A Doctrine entity is deliberately non-final (proxy/lazy hydration), so the
// "abstract or final" rule is suppressed for this class only.
// phpcs:disable SlevomatCodingStandard.Classes.RequireAbstractOrFinal.ClassNeitherAbstractNorFinal
class SmartThingsSensor implements SmartThingsSensorInterface
{
    #[ORM\Id]
    #[ORM\Column(name: 'device_id', type: Types::STRING, length: 64, nullable: false)]
    private ?string $deviceId = null;

    #[ORM\Column(type: Types::FLOAT, nullable: true)]
    private ?float $humidity = null;

    #[ORM\Column(name: 'humidity_at', type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?DateTimeImmutable $humidityAt = null;

    #[ORM\Column(type: Types::STRING, length: 255, nullable: true)]
    private ?string $label = null;

    #[ORM\Column(type: Types::STRING, length: 255, nullable: true)]
    private ?string $room = null;

    #[ORM\Column(type: Types::FLOAT, nullable: true)]
    private ?float $temperature = null;

    #[ORM\Column(name: 'temperature_at', type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?DateTimeImmutable $temperatureAt = null;

    final public function getDeviceId(): ?string
    {
        return $this->deviceId;
    }

    final public function getHumidity(): ?float
    {
        return $this->humidity;
    }

    final public function getHumidityAt(): ?DateTimeImmutable
    {
        return $this->humidityAt;
    }

    final public function getLabel(): ?string
    {
        return $this->label;
    }

    final public function getRoom(): ?string
    {
        return $this->room;
    }

    final public function getTemperature(): ?float
    {
        return $this->temperature;
    }

    final public function getTemperatureAt(): ?DateTimeImmutable
    {
        return $this->temperatureAt;
    }

    final public function setDeviceId(?string $deviceId): self
    {
        $this->deviceId = $deviceId;

        return $this;
    }

    final public function setHumidity(?float $humidity): self
    {
        $this->humidity = $humidity;

        return $this;
    }

    final public function setHumidityAt(?DateTimeImmutable $humidityAt): self
    {
        $this->humidityAt = $humidityAt;

        return $this;
    }

    final public function setLabel(?string $label): self
    {
        $this->label = $label;

        return $this;
    }

    final public function setRoom(?string $room): self
    {
        $this->room = $room;

        return $this;
    }

    final public function setTemperature(?float $temperature): self
    {
        $this->temperature = $temperature;

        return $this;
    }

    final public function setTemperatureAt(?DateTimeImmutable $temperatureAt): self
    {
        $this->temperatureAt = $temperatureAt;

        return $this;
    }
}
// phpcs:enable SlevomatCodingStandard.Classes.RequireAbstractOrFinal.ClassNeitherAbstractNorFinal
