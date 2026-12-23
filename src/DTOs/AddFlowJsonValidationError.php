<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class AddFlowJsonValidationError extends DTO
{
    #[Format('int32')]
    public int $columnEnd;

    #[Format('int32')]
    public int $columnStart;

    public string $error;

    public string $errorType;

    #[Format('int32')]
    public int $lineEnd;

    #[Format('int32')]
    public int $lineStart;

    public string $message;
}
