<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\SpeedLimitTimeUnit;
use \SDKRuntime\Attributes\{Format, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class SendingSpeedLimit3 extends DTO
{
    #[RequestOnly, Required, Format('int32')]
    public int $amount;

    #[RequestOnly]
    public SpeedLimitTimeUnit $timeUnit;
}
