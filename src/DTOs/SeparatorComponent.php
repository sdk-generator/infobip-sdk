<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{ComponentType4, Spacing};
use \SDKRuntime\Attributes\Pattern;
use \SDKRuntime\Models\DTO;

final class SeparatorComponent extends DTO
{
    public ComponentType4 $type;

    #[Pattern('^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$')]
    public string $color;

    public Spacing $margin;
}
