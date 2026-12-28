<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\DailyLimit;
use \TypedArray\TypedCollection;

final class DailyLimitArray extends TypedCollection
{
    protected DailyLimit $type;
}
