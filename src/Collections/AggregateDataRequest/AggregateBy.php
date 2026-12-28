<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\AggregateDataRequest;

use \InfobipSDK\Enums\TrafficAggregate;
use \TypedArray\TypedCollection;

final class AggregateBy extends TypedCollection
{
    protected TrafficAggregate $type;
}
