<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\Event8;
use \TypedArray\TypedCollection;

final class KakaoBrandMessageEvents extends TypedCollection
{
    protected Event8 $type;
}
