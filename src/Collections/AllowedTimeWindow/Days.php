<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\AllowedTimeWindow;

use \InfobipSDK\Enums\AllowedDay;
use \TypedArray\TypedCollection;

final class Days extends TypedCollection
{
    protected AllowedDay $type;
}
