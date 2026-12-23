<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fAppleMessagesForBusinessSubscri2dc2f8f1837a4c8a,
    N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fAppleMessagesForBusinessSubscri492cf4ecf817a2df,
    Strings
};
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fAppleMessagesForBusinessSubscriptionRequest extends DTO
{
    #[Items(min: 0, max: 255)]
    public N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fAppleMessagesForBusinessSubscri492cf4ecf817a2df $criteria;

    #[Required, Items(min: 0, max: 255)]
    public N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fAppleMessagesForBusinessSubscri2dc2f8f1837a4c8a $events;

    #[Items(min: 0, max: 255)]
    public Strings $keywords;

    #[Length(min: 1, max: 255)]
    public string $name;

    #[Required]
    public N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fProfileRequest $profile;

    #[Items(min: 0, max: 255)]
    public Strings $resources;

    #[Length(min: 0, max: 255)]
    public string $subscriptionGroupId;

    #[Required, Length(min: 1, max: 255)]
    public string $subscriptionId;

    #[Items(min: 0, max: 255)]
    public Strings $users;
}
