<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Subscriptions\Resource1\Subscription\ByChannel\BySubscriptionId\Put\WhatsappNoIdSubscriptionRequest;

use \InfobipSDK\Enums\Subscriptions\Resource1\Subscription\ByChannel\Post\SimpleWhatsappEvents;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected SimpleWhatsappEvents $type;
}
