<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\EventWithFormat7;
use \TypedArray\TypedCollection;

final class OpenChannel2Events extends TypedCollection
{
    protected string|EventWithFormat7 $type;
}
