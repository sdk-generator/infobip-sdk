<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\SpeedLimitTimeUnit;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class SendingSpeedLimit extends DTO
{
    #[Required, Format('int32')]
    public int $amount;

    public SpeedLimitTimeUnit $timeUnit;
}
