<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\FacebookNoIdSubscriptionRequest;

use \InfobipSDK\DTOs\FormatAwareFacebookEvents;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected string|FormatAwareFacebookEvents $type;
}
