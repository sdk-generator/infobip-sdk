<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\EventWithFormat5;
use \TypedArray\TypedCollection;

final class MMS2Events extends TypedCollection
{
    protected string|EventWithFormat5 $type;
}
