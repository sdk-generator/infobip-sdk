<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\NumberPoolUsageApiResponse;
use \TypedArray\TypedCollection;

final class NumberPoolUsageApiResponseArray extends TypedCollection
{
    protected NumberPoolUsageApiResponse $type;
}
