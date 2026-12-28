<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Models\DTO;

final class HangupRestriction extends DTO
{
    #[Format('int32'), Range(min: 0)]
    public int $minRingingTime;
}
