<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class DialData extends DTO
{
    public string $callId;

    public int $duration;

    #[Format('int32')]
    public int $errorCodeId;

    public string $errorCodeName;
}
