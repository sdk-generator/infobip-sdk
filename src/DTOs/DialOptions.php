<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Models\DTO;

final class DialOptions extends DTO
{
    public CustomRingback $customRingback;

    #[Format('int32'), Range(min: 1)]
    public int $maxCallDuration;

    public string $senderId;
}
