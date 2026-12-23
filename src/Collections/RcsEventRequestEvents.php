<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\RcsEvent;
use \TypedArray\TypedCollection;

final class RcsEventRequestEvents extends TypedCollection
{
    protected RcsEvent $type;
}
