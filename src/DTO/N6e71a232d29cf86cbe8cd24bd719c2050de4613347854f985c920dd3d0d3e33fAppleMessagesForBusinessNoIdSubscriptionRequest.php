<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fAppleMessagesForBusinessNoIdSub5f8a252145ff6323,
    N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fAppleMessagesForBusinessNoIdSubba32d944db1c5ce3,
    Strings
};
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fAppleMessagesForBusinessNoIdSubscriptionRequest extends DTO
{
    #[Items(min: 0, max: 255)]
    public N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fAppleMessagesForBusinessNoIdSub5f8a252145ff6323 $criteria;

    #[Required, Items(min: 0, max: 255)]
    public N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fAppleMessagesForBusinessNoIdSubba32d944db1c5ce3 $events;

    #[Items(min: 0, max: 255)]
    public Strings $keywords;

    #[Length(min: 1, max: 255)]
    public string $name;

    #[Required]
    public N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fIdOnlyProfileRequest $profile;

    #[Items(min: 0, max: 255)]
    public Strings $resources;

    #[Length(min: 0, max: 255)]
    public string $subscriptionGroupId;

    #[Items(min: 0, max: 255)]
    public Strings $users;
}
