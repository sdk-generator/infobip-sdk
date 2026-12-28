<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Subscriptions\Resource1\Subscription\ByChannel\BySubscriptionId\Put\SmsNoIdSubscriptionRequest;

use \InfobipSDK\DTOs\Subscriptions\Resource1\Subscription\ByChannel\Post\FormatAwareSmsEvents;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected string|FormatAwareSmsEvents $type;
}
