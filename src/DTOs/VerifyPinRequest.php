<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class VerifyPinRequest extends DTO
{
    #[RequestOnly, Required]
    public string $pin;
}
