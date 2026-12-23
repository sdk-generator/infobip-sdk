<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\EventWithFormat3;
use \TypedArray\TypedCollection;

final class Subscription2Events extends TypedCollection
{
    protected string|EventWithFormat3 $type;
}
