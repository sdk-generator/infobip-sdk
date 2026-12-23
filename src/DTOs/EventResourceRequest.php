<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class EventResourceRequest extends DTO
{
    public ?string $eventId;

    public ?string $interactionId;

    public ?stdClass $properties;
}
