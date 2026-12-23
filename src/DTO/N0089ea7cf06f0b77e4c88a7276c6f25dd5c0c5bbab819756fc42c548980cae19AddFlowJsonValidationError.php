<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N0089ea7cf06f0b77e4c88a7276c6f25dd5c0c5bbab819756fc42c548980cae19AddFlowJsonValidationError extends DTO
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
