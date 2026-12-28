<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\BlocklistSubscriptionRequest;

use \InfobipSDK\DTOs\FormatAwareBlocklistEvents;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected string|FormatAwareBlocklistEvents $type;
}
