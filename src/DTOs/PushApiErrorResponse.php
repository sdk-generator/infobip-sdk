<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class PushApiErrorResponse extends DTO
{
    #[Required, Format('int32')]
    public int $errorCode;

    #[Required]
    public string $errorMessage;
}
