<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Pattern};
use \SDKRuntime\Models\DTO;

final class CallsConfigurationCreateRequest extends DTO
{
    #[Pattern('^[a-zA-Z0-9_-]*$'), Length(min: 1, max: 128)]
    public string $id;

    #[Length(min: 1, max: 128)]
    public string $name;
}
