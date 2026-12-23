<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ComponentType3;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class HeroComponent extends DTO
{
    #[Required]
    public ComponentType3 $type;
}
