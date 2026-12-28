<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Subscriptions\Resource1\Subscription\ByChannel\BySubscriptionId\Put\AppleMessagesForBusinessNoIdSubscriptionRequest;

use \InfobipSDK\DTOs\Subscriptions\Resource1\Subscription\ByChannel\Post\FormatAwareAppleMessagesForBusinessEvents;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected string|FormatAwareAppleMessagesForBusinessEvents $type;
}
