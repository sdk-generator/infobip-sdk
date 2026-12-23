<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\EventWithFormat2;
use \TypedArray\TypedCollection;

final class BlocklistEvents extends TypedCollection
{
    protected string|EventWithFormat2 $type;
}
