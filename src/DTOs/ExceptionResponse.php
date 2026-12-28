<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class ExceptionResponse extends DTO
{
    #[Format('int32')]
    public int $errorCode;

    public string $errorMessage;
}
