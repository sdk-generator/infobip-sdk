<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class N0b965bbf4d30392749e4c8a67c9c9019687026499d9a24d369daabb6b31c98b8PushApiErrorResponse extends DTO
{
    #[Required, Format('int32')]
    public int $errorCode;

    #[Required]
    public string $errorMessage;
}
