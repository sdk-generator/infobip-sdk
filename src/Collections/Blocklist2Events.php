<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\EventWithFormat2;
use \TypedArray\TypedCollection;

final class Blocklist2Events extends TypedCollection
{
    protected string|EventWithFormat2 $type;
}
