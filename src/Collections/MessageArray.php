<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\Message;
use \TypedArray\TypedCollection;

final class MessageArray extends TypedCollection
{
    protected Message $type;
}
