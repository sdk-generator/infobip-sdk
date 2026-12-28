<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Otp extends DTO
{
    #[Required, Length(min: 1, max: 10)]
    public string $value;
}
