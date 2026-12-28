<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\SMSBinaryMessage;

use \InfobipSDK\DTOs\SMSBinaryMessage\Destination;
use \TypedArray\TypedCollection;

final class DestinationArray extends TypedCollection
{
    protected Destination $type;
}
