<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Subscriptions\Resource1\Subscription;

use \InfobipSDK\Enums\SubscriptionChannel;
use \SDKRuntime\Request\UriParams;

final class ByChannel extends UriParams
{
    public SubscriptionChannel $channel;
}
