<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class Payload extends DTO
{
    #[Required]
    public int $createdAt;

    #[Discriminator('type', ['HIGH_BOUNCE_RATE_BLOCKED' => HighDomainBounceBlockEvent::class, 'HIGH_BOUNCE_RATE_WARNING' => HighDomainBounceWarnEvent::class]), Required]
    public HighDomainBounceBlockEvent|HighDomainBounceWarnEvent $eventDetails;

    #[Required]
    public string $eventId;
}
