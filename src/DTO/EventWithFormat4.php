<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Event4;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class EventWithFormat4 extends DTO
{
    #[Required]
    public Event4 $event;

    #[Required]
    public string $format;
}
