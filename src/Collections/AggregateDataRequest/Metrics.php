<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\AggregateDataRequest;

use \InfobipSDK\Enums\MetricType;
use \TypedArray\TypedCollection;

final class Metrics extends TypedCollection
{
    protected MetricType $type;
}
