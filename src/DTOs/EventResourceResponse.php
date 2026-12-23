<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{EventResourceResponseMetadata, EventResourceResponseProperties};
use \SDKRuntime\Models\DTO;

final class EventResourceResponse extends DTO
{
    public string $definitionId;

    public string $eventId;

    public ?EventResourceResponseMetadata $metadata;

    public string $occurredTime;

    public ?EventResourceResponseProperties $properties;
}
