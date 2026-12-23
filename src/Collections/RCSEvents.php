<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\Event12;
use \TypedArray\TypedCollection;

final class RCSEvents extends TypedCollection
{
    protected Event12 $type;
}
