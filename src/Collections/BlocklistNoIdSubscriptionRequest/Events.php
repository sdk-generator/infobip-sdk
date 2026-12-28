<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\BlocklistNoIdSubscriptionRequest;

use \InfobipSDK\DTOs\FormatAwareBlocklistEvents;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected string|FormatAwareBlocklistEvents $type;
}
