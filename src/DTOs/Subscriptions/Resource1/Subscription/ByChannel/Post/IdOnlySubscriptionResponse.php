<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Subscriptions\Resource1\Subscription\ByChannel\Post;

use \InfobipSDK\DTOs\Subscriptions\Resource1\Profiles\Post\IdOnlyProfileResponse;
use \SDKRuntime\Models\DTO;

final class IdOnlySubscriptionResponse extends DTO
{
    public IdOnlyProfileResponse $profile;

    public string $subscriptionId;
}
