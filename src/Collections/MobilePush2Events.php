<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\Event10;
use \TypedArray\TypedCollection;

final class MobilePush2Events extends TypedCollection
{
    protected Event10 $type;
}
