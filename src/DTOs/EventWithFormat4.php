<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Event5;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class EventWithFormat4 extends DTO
{
    #[Required]
    public Event5 $event;

    #[Required]
    public string $format;
}
