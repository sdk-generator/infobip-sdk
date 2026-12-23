<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\MessagesApiMessageListItem;
use \TypedArray\TypedCollection;

final class MessagesApiMessageListSectionItems extends TypedCollection
{
    protected MessagesApiMessageListItem $type;
}
