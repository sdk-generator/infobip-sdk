<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class CallsConfigurationUpdateRequest extends DTO
{
    #[Length(min: 1, max: 128)]
    public string $name;
}
