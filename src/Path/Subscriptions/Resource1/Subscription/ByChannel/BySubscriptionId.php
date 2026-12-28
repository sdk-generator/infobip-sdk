<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Subscriptions\Resource1\Subscription\ByChannel;

use \InfobipSDK\Enums\SubscriptionChannel;
use \SDKRuntime\Request\UriParams;

final class BySubscriptionId extends UriParams
{
    public SubscriptionChannel $channel;

    public string $subscriptionId;
}
