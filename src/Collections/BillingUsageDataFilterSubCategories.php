<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\SubCategories;
use \TypedArray\TypedCollection;

final class BillingUsageDataFilterSubCategories extends TypedCollection
{
    protected SubCategories $type;
}
