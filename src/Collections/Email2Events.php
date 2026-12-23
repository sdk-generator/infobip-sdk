<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\Event4;
use \TypedArray\TypedCollection;

final class Email2Events extends TypedCollection
{
    protected Event4 $type;
}
