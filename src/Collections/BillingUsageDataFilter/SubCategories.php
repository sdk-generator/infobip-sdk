<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\BillingUsageDataFilter;

use \InfobipSDK\Enums\BillingUsageDataFilterSubCategories;
use \TypedArray\TypedCollection;

final class SubCategories extends TypedCollection
{
    protected BillingUsageDataFilterSubCategories $type;
}
