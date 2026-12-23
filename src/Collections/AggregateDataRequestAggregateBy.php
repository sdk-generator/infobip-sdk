<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\TrafficAggregate;
use \TypedArray\TypedCollection;

final class AggregateDataRequestAggregateBy extends TypedCollection
{
    protected TrafficAggregate $type;
}
