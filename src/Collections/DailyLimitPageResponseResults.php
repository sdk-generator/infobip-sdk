<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\DailyLimit;
use \TypedArray\TypedCollection;

final class DailyLimitPageResponseResults extends TypedCollection
{
    protected DailyLimit $type;
}
