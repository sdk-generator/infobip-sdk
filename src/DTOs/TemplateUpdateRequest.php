<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class TemplateUpdateRequest extends DTO
{
    #[Required, Pattern('^[\\p{L}0-9 ]*$'), Length(min: 0, max: 64)]
    public string $name;
}
