<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\SendResult;

use \stdClass;
use \TypedArray\TypedCollection;

final class Messages extends TypedCollection
{
    protected stdClass $type;
}
