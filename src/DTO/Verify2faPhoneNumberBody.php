<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class Verify2faPhoneNumberBody extends DTO
{
    #[RequestOnly, Required]
    public string $pin;
}
