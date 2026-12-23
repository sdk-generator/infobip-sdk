<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\EventWithFormat8;
use \TypedArray\TypedCollection;

final class SMS2Events extends TypedCollection
{
    protected string|EventWithFormat8 $type;
}
