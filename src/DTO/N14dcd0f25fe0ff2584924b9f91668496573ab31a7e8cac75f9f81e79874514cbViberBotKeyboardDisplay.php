<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Models\DTO;

final class N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotKeyboardDisplay extends DTO
{
    public bool $nativeKeyboardHeight;

    #[Format('int32'), Range(min: 40, max: 70)]
    public int $percentageOfKeyboardOccupancy;
}
