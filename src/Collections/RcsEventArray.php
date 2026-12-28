<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\RcsEvent;
use \TypedArray\TypedCollection;

final class RcsEventArray extends TypedCollection
{
    protected RcsEvent $type;
}
