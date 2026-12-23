<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fSubscriptionResponseCriteria,
    N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fSubscriptionResponseEvents, Strings
};
use \SDKRuntime\Models\DTO;

final class N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fSubscriptionResponse extends DTO
{
    public N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fSubscriptionResponseCriteria $criteria;

    public N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fSubscriptionResponseEvents $events;

    public Strings $keywords;

    public string $name;

    public N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fIdOnlyProfileResponse $profile;

    public Strings $resources;

    public string $subscriptionGroupId;

    public string $subscriptionId;

    public Strings $users;
}
