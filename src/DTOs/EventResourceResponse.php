<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\EventResourceResponse\{Metadata, Properties};
use \SDKRuntime\Models\DTO;

final class EventResourceResponse extends DTO
{
    public string $definitionId;

    public string $eventId;

    public ?Metadata $metadata;

    public string $occurredTime;

    public ?Properties $properties;
}
