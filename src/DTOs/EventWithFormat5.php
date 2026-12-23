<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Event9;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class EventWithFormat5 extends DTO
{
    #[Required]
    public Event9 $event;

    #[Required]
    public string $format;
}
