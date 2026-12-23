<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\Event7;
use \TypedArray\TypedCollection;

final class KakaoBrandMessageEvents extends TypedCollection
{
    protected Event7 $type;
}
