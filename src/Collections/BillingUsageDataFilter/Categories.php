<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\BillingUsageDataFilter;

use \InfobipSDK\Enums\BillingUsageDataFilterCategories;
use \TypedArray\TypedCollection;

final class Categories extends TypedCollection
{
    protected BillingUsageDataFilterCategories $type;
}
