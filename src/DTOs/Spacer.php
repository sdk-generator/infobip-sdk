<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Spacing;
use \InfobipSDK\Enums\LineOa\Resource1\Logs\Get\ComponentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Spacer extends DTO
{
    #[Required]
    public ComponentType $type;

    public Spacing $size;
}
