<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Event8;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class EventWithFormat8 extends DTO
{
    #[Required]
    public Event8 $event;

    #[Required]
    public string $format;
}
