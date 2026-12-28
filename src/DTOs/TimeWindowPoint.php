<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class TimeWindowPoint extends DTO
{
    #[Format('int32')]
    public int $hour;

    #[Format('int32')]
    public int $minute;
}
