<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class TagCreateRequest extends DTO
{
    #[Required, Pattern('^[^,]+$'), Length(min: 1)]
    public string $name;
}
