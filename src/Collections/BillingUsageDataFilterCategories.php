<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\Categories;
use \TypedArray\TypedCollection;

final class BillingUsageDataFilterCategories extends TypedCollection
{
    protected Categories $type;
}
