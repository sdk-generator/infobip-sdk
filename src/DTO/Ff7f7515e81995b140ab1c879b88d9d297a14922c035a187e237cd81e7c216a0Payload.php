<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class Ff7f7515e81995b140ab1c879b88d9d297a14922c035a187e237cd81e7c216a0Payload extends DTO
{
    #[Required]
    public int $createdAt;

    #[Discriminator('type', ['HIGH_BOUNCE_RATE_BLOCKED' => Ff7f7515e81995b140ab1c879b88d9d297a14922c035a187e237cd81e7c216a0HighDomainBounceBlockEvent::class, 'HIGH_BOUNCE_RATE_WARNING' => Ff7f7515e81995b140ab1c879b88d9d297a14922c035a187e237cd81e7c216a0HighDomainBounceWarnEvent::class]), Required]
    public Ff7f7515e81995b140ab1c879b88d9d297a14922c035a187e237cd81e7c216a0HighDomainBounceBlockEvent|Ff7f7515e81995b140ab1c879b88d9d297a14922c035a187e237cd81e7c216a0HighDomainBounceWarnEvent $eventDetails;

    #[Required]
    public string $eventId;
}
