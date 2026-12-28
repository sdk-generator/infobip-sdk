<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Subscriptions\Resource1\Subscription\ByChannel\BySubscriptionId\Put;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class IdOnlyProfileRequest extends DTO
{
    #[Required, Length(min: 1, max: 255)]
    public string $profileId;
}
