<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Subscriptions\Resource1\Subscription\ByChannel\BySubscriptionId\Put\BlocklistNoIdSubscriptionRequest;

use \InfobipSDK\DTOs\Subscriptions\Resource1\Subscription\ByChannel\Post\FormatAwareBlocklistEvents;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected string|FormatAwareBlocklistEvents $type;
}
