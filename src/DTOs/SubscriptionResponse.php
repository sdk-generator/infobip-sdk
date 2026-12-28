<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{ApplicationEntityPairArray, Strings};
use \InfobipSDK\Collections\SubscriptionResponse\Events;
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
