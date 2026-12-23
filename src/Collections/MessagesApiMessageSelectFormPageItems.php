<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\MessagesApiMessageFormSelectPageItem;
use \TypedArray\TypedCollection;

final class MessagesApiMessageSelectFormPageItems extends TypedCollection
{
    protected MessagesApiMessageFormSelectPageItem $type;
}
