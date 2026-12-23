<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\EventWithFormat2Event;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class EventWithFormat2 extends DTO
{
    #[Required]
    public EventWithFormat2Event $event;

    #[Required]
    public string $format;
}
