<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\PriorityTimeUnit;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class PriorityTimeData extends DTO
{
    #[Format('int32')]
    public int $amount;

    public PriorityTimeUnit $timeUnit;
}
