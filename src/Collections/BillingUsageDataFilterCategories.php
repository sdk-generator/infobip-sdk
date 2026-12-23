<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\BillingUsageDataFilterCategories as BillingUsageDataFilterCategories2;
use \TypedArray\TypedCollection;

final class BillingUsageDataFilterCategories extends TypedCollection
{
    protected BillingUsageDataFilterCategories2 $type;
}
