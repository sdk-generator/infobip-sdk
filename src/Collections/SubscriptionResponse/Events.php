<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\SubscriptionResponse;

use \InfobipSDK\DTOs\FormatAwareEvent;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected string|FormatAwareEvent $type;
}
