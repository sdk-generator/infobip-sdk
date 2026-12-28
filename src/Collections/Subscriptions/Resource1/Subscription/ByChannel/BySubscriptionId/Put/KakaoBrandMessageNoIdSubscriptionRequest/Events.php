<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Subscriptions\Resource1\Subscription\ByChannel\BySubscriptionId\Put\KakaoBrandMessageNoIdSubscriptionRequest;

use \InfobipSDK\Enums\Subscriptions\Resource1\Subscription\ByChannel\Post\SimpleKakaoBrandMessageEvents;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected SimpleKakaoBrandMessageEvents $type;
}
