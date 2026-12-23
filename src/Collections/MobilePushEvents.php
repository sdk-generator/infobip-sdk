<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\Event10;
use \TypedArray\TypedCollection;

final class MobilePushEvents extends TypedCollection
{
    protected Event10 $type;
}
