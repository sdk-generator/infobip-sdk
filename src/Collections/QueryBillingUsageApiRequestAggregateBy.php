<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\BillingUsageAggregate;
use \TypedArray\TypedCollection;

final class QueryBillingUsageApiRequestAggregateBy extends TypedCollection
{
    protected BillingUsageAggregate $type;
}
