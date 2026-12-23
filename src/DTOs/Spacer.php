<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{ComponentType3, Spacing};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Spacer extends DTO
{
    #[Required]
    public ComponentType3 $type;

    public Spacing $size;
}
