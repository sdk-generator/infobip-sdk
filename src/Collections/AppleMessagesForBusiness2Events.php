<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\EventWithFormat;
use \TypedArray\TypedCollection;

final class AppleMessagesForBusiness2Events extends TypedCollection
{
    protected string|EventWithFormat $type;
}
