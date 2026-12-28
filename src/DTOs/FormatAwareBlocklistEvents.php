<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\SimpleBlocklistEvents;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class FormatAwareBlocklistEvents extends DTO
{
    #[Required]
    public SimpleBlocklistEvents $event;

    #[Required]
    public string $format;
}
