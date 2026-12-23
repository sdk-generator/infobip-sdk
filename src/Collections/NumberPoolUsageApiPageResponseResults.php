<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\NumberPoolUsageApiResponse;
use \TypedArray\TypedCollection;

final class NumberPoolUsageApiPageResponseResults extends TypedCollection
{
    protected NumberPoolUsageApiResponse $type;
}
