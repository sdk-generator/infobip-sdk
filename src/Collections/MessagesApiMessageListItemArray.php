<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\MessagesApiMessageListItem;
use \TypedArray\TypedCollection;

final class MessagesApiMessageListItemArray extends TypedCollection
{
    protected MessagesApiMessageListItem $type;
}
