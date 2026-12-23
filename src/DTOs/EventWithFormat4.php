<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\EventWithFormat4Event;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class EventWithFormat4 extends DTO
{
    #[Required]
    public EventWithFormat4Event $event;

    #[Required]
    public string $format;
}
