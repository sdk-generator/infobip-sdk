<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class IdOnlySubscriptionResponse extends DTO
{
    public IdOnlyProfileResponse $profile;

    public string $subscriptionId;
}
