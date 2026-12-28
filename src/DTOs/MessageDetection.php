<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Models\DTO;

final class MessageDetection extends DTO
{
    #[Format('int32'), Range(min: 1, max: 60)]
    public int $timeout;
}
