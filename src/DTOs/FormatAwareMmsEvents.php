<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\SimpleMmsEvents;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class FormatAwareMmsEvents extends DTO
{
    #[Required]
    public SimpleMmsEvents $event;

    #[Required]
    public string $format;
}
