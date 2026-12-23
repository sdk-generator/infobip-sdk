<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Event3;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class EventWithFormat2 extends DTO
{
    #[Required]
    public Event3 $event;

    #[Required]
    public string $format;
}
