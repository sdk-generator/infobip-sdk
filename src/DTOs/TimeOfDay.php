<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Models\DTO;

final class TimeOfDay extends DTO
{
    #[Format('int32'), Range(min: 0, max: 23)]
    public int $hour;

    #[Format('int32'), Range(min: 0, max: 59)]
    public int $minute;
}
