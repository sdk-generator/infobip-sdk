<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\BillingUsageDataFilterCategoriesItem;
use \TypedArray\TypedCollection;

final class BillingUsageDataFilterCategories extends TypedCollection
{
    protected BillingUsageDataFilterCategoriesItem $type;
}
