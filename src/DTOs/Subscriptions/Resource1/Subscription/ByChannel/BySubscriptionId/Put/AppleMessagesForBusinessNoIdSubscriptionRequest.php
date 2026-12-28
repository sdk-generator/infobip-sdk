<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Subscriptions\Resource1\Subscription\ByChannel\BySubscriptionId\Put;

use \InfobipSDK\Collections\{ApplicationEntityPairArray, Strings};
use \InfobipSDK\Collections\Subscriptions\Resource1\Subscription\ByChannel\BySubscriptionId\Put\AppleMessagesForBusinessNoIdSubscriptionRequest\Events;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class AppleMessagesForBusinessNoIdSubscriptionRequest extends DTO
{
    #[Length(min: 0, max: 255)]
    public ApplicationEntityPairArray $criteria;

    #[Required, Length(min: 0, max: 255)]
    public Events $events;

    #[Length(min: 0, max: 255)]
    public Strings $keywords;

    #[Length(min: 1, max: 255)]
    public string $name;

    #[Required]
    public IdOnlyProfileRequest $profile;

    #[Length(min: 0, max: 255)]
    public Strings $resources;

    #[Length(min: 0, max: 255)]
    public string $subscriptionGroupId;

    #[Length(min: 0, max: 255)]
    public Strings $users;
}
