<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\Event18;
use \TypedArray\TypedCollection;

final class Zalo2Events extends TypedCollection
{
    protected Event18 $type;
}
