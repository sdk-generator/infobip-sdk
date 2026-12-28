<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Title extends DTO
{
    #[Required, Length(min: 9, max: 65)]
    public string $value;
}
