<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\LineOa\Resource1\Logs\Get;

use \InfobipSDK\Enums\Spacing;
use \InfobipSDK\Enums\LineOa\Resource1\Logs\Get\ComponentType;
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Separator extends DTO
{
    #[Required]
    public ComponentType $type;

    #[Pattern('^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$')]
    public string $color;

    public Spacing $margin;
}
