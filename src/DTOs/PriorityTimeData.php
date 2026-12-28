<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\PriorityTimeUnit;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class PriorityTimeData extends DTO
{
    #[Format('int32')]
    public int $amount;

    public PriorityTimeUnit $timeUnit;
}
