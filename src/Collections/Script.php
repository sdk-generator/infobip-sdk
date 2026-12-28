<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \stdClass;
use \TypedArray\TypedCollection;

final class Script extends TypedCollection
{
    protected string|stdClass $type;
}
