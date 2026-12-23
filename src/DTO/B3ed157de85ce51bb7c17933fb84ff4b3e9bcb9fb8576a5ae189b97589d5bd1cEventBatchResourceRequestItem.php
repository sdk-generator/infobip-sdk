<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\B3ed157de85ce51bb7c17933fb84ff4b3e9bcb9fb8576a5ae189b97589d5bd1cEventBatchResourceRequestItemProperties;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class B3ed157de85ce51bb7c17933fb84ff4b3e9bcb9fb8576a5ae189b97589d5bd1cEventBatchResourceRequestItem extends DTO
{
    #[Required]
    public string $definitionId;

    public ?string $eventId;

    #[Required]
    public B3ed157de85ce51bb7c17933fb84ff4b3e9bcb9fb8576a5ae189b97589d5bd1cEventBatchResourceRequestItemIdentifier $identifier;

    #[Required]
    public string $occurredTime;

    public ?B3ed157de85ce51bb7c17933fb84ff4b3e9bcb9fb8576a5ae189b97589d5bd1cEventBatchResourceRequestItemProperties $properties;
}
