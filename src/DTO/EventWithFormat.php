<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Event2;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class EventWithFormat extends DTO
{
    #[Required]
    public Event2 $event;

    #[Required]
    public string $format;
}
