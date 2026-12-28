<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Subscriptions\Resource1\Subscription\ByChannel\Get;

use \InfobipSDK\Collections\{ApplicationEntityPairArray, Strings};
use \InfobipSDK\Collections\Subscriptions\Resource1\Subscription\ByChannel\Get\SubscriptionResponse\Events;
use \InfobipSDK\DTOs\Subscriptions\Resource1\Profiles\Post\IdOnlyProfileResponse;
use \SDKRuntime\Models\DTO;

final class SubscriptionResponse extends DTO
{
    public ApplicationEntityPairArray $criteria;

    public Events $events;

    public Strings $keywords;

    public string $name;

    public IdOnlyProfileResponse $profile;

    public Strings $resources;

    public string $subscriptionGroupId;

    public string $subscriptionId;

    public Strings $users;
}
