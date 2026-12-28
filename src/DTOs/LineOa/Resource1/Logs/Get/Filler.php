<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\LineOa\Resource1\Logs\Get;

use \InfobipSDK\Enums\LineOa\Resource1\Logs\Get\ComponentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Filler extends DTO
{
    #[Required]
    public ComponentType $type;
}
