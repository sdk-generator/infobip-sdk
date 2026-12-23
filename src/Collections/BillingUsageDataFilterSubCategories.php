<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\BillingUsageDataFilterSubCategoriesItem;
use \TypedArray\TypedCollection;

final class BillingUsageDataFilterSubCategories extends TypedCollection
{
    protected BillingUsageDataFilterSubCategoriesItem $type;
}
