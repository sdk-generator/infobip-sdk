<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\MetricType;
use \TypedArray\TypedCollection;

final class AggregateDataRequestMetrics extends TypedCollection
{
    protected MetricType $type;
}
