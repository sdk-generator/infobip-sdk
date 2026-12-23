<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\TimeSpan;
use \TypedArray\TypedCollection;

final class AggregateDataFilterTimeToSeenFromDelivered extends TypedCollection
{
    protected TimeSpan $type;
}
