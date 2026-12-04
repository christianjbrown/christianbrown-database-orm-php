<?php

declare(strict_types=1);

namespace ChristianBrown\Database\Entity;

use DateTimeImmutable;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * The single row holding the latest Met Office weather. The poller overwrites it
 * on every run, and the smart home reader serves its payload as it is.
 */
#[ORM\Entity]
#[ORM\Table(name: 'met_office_current')]
// A Doctrine entity is deliberately non-final (proxy/lazy hydration), so the
// "abstract or final" rule is suppressed for this class only.
// phpcs:disable SlevomatCodingStandard.Classes.RequireAbstractOrFinal.ClassNeitherAbstractNorFinal
class MetOfficeCurrentWeather implements MetOfficeCurrentWeatherInterface
{
    #[ORM\Id]
    #[ORM\Column(type: Types::SMALLINT, nullable: false)]
    private int $id = self::ROW_ID;

    /**
     * @var null|array<string, mixed>
     */
    #[ORM\Column(type: Types::JSON, nullable: true)]
    private ?array $payload = null;

    #[ORM\Column(name: 'recorded_at', type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?DateTimeImmutable $recordedAt = null;

    final public function getId(): int
    {
        return $this->id;
    }

    /**
     * @return null|array<string, mixed>
     */
    final public function getPayload(): ?array
    {
        return $this->payload;
    }

    final public function getRecordedAt(): ?DateTimeImmutable
    {
        return $this->recordedAt;
    }

    /**
     * @param null|array<string, mixed> $payload
     */
    final public function setPayload(?array $payload): self
    {
        $this->payload = $payload;

        return $this;
    }

    final public function setRecordedAt(?DateTimeImmutable $recordedAt): self
    {
        $this->recordedAt = $recordedAt;

        return $this;
    }
}
// phpcs:enable SlevomatCodingStandard.Classes.RequireAbstractOrFinal.ClassNeitherAbstractNorFinal
