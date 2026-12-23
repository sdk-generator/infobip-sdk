<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\EventWithFormatEvent;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class EventWithFormat extends DTO
{
    #[Required]
    public EventWithFormatEvent $event;

    #[Required]
    public string $format;
}
