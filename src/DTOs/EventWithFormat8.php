<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\EventWithFormat8Event;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class EventWithFormat8 extends DTO
{
    #[Required]
    public EventWithFormat8Event $event;

    #[Required]
    public string $format;
}
