<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\EventWithFormat;
use \TypedArray\TypedCollection;

final class AppleMessagesForBusinessEvents extends TypedCollection
{
    protected string|EventWithFormat $type;
}
