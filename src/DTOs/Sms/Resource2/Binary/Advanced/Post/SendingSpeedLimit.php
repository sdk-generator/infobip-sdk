<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Sms\Resource2\Binary\Advanced\Post;

use \InfobipSDK\Enums\SpeedLimitTimeUnit;
use \SDKRuntime\Attributes\{Format, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class SendingSpeedLimit extends DTO
{
    #[RequestOnly, Required, Format('int32')]
    public int $amount;

    #[RequestOnly]
    public SpeedLimitTimeUnit $timeUnit;
}
