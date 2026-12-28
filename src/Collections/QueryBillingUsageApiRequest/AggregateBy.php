<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\QueryBillingUsageApiRequest;

use \InfobipSDK\Enums\BillingUsageAggregate;
use \TypedArray\TypedCollection;

final class AggregateBy extends TypedCollection
{
    protected BillingUsageAggregate $type;
}
