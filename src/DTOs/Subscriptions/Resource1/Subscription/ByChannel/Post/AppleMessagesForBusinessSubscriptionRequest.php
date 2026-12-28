<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Subscriptions\Resource1\Subscription\ByChannel\Post;

use \InfobipSDK\Collections\{ApplicationEntityPairArray, Strings};
use \InfobipSDK\Collections\Subscriptions\Resource1\Subscription\ByChannel\Post\AppleMessagesForBusinessSubscriptionRequest\Events;
use \InfobipSDK\DTOs\Subscriptions\Resource1\Profiles\Post\ProfileRequest;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class AppleMessagesForBusinessSubscriptionRequest extends DTO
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
    public ProfileRequest $profile;

    #[Length(min: 0, max: 255)]
    public Strings $resources;

    #[Length(min: 0, max: 255)]
    public string $subscriptionGroupId;

    #[Required, Length(min: 1, max: 255)]
    public string $subscriptionId;

    #[Length(min: 0, max: 255)]
    public Strings $users;
}
