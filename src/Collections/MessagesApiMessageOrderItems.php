<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\MessagesApiMessageOrderItem;
use \TypedArray\TypedCollection;

final class MessagesApiMessageOrderItems extends TypedCollection
{
    protected MessagesApiMessageOrderItem $type;
}
