<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\EventBatchResourceRequestItemProperties;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class EventBatchResourceRequestItem extends DTO
{
    #[Required]
    public string $definitionId;

    public ?string $eventId;

    #[Required]
    public EventBatchResourceRequestItemIdentifier $identifier;

    #[Required]
    public string $occurredTime;

    public ?EventBatchResourceRequestItemProperties $properties;
}
