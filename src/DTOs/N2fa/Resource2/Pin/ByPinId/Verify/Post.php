<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\N2fa\Resource2\Pin\ByPinId\Verify;

use \SDKRuntime\Attributes\{RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[RequestOnly, Required]
    public string $pin;
}
