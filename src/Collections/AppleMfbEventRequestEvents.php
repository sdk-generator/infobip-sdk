<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\AppleMfbEvent;
use \TypedArray\TypedCollection;

final class AppleMfbEventRequestEvents extends TypedCollection
{
    protected AppleMfbEvent $type;
}
