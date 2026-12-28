<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Sms\Resource3\Messages\Post;

use \InfobipSDK\Enums\SpeedLimitTimeUnit;
use \SDKRuntime\Attributes\{Format, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class SendingSpeedLimit extends DTO
{
    #[Required, Format('int32')]
    public int $amount;

    #[RequestOnly]
    public SpeedLimitTimeUnit $timeUnit;
}
