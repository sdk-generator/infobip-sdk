<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Models\DTO;

final class ViberBotKeyboardDisplay extends DTO
{
    public bool $nativeKeyboardHeight;

    #[Format('int32'), Range(min: 40, max: 70)]
    public int $percentageOfKeyboardOccupancy;
}
