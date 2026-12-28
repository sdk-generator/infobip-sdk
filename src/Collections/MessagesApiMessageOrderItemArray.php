<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\MessagesApiMessageOrderItem;
use \TypedArray\TypedCollection;

final class MessagesApiMessageOrderItemArray extends TypedCollection
{
    protected MessagesApiMessageOrderItem $type;
}
