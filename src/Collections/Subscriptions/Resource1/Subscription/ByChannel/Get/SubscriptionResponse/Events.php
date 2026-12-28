<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Subscriptions\Resource1\Subscription\ByChannel\Get\SubscriptionResponse;

use \InfobipSDK\DTOs\Subscriptions\Resource1\Subscription\ByChannel\Get\FormatAwareEvent;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected string|FormatAwareEvent $type;
}
