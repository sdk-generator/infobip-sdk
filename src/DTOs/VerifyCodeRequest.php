<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class VerifyCodeRequest extends DTO
{
    #[Required, Pattern('\\d+')]
    public string $code;
}
