<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\SimpleFacebookEvents;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class FormatAwareFacebookEvents extends DTO
{
    #[Required]
    public SimpleFacebookEvents $event;

    #[Required]
    public string $format;
}
