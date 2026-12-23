<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\EventWithFormat4;
use \TypedArray\TypedCollection;

final class Facebook2Events extends TypedCollection
{
    protected string|EventWithFormat4 $type;
}
