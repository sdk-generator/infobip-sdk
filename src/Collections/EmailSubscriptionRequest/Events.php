<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\EmailSubscriptionRequest;

use \InfobipSDK\Enums\SimpleEmailEvents;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected SimpleEmailEvents $type;
}
