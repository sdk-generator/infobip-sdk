<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\Platform4;
use \TypedArray\TypedCollection;

final class BillingUsageDataFilterPlatforms extends TypedCollection
{
    protected Platform4 $type;
}
