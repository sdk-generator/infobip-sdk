<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\CustomerEngagementSubscriptionRequest;

use \InfobipSDK\Enums\SimpleAgentOsEvents;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected SimpleAgentOsEvents $type;
}
