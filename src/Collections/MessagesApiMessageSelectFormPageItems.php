<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\MessagesApiMessageFormSelectPageItem;
use \TypedArray\TypedCollection;

final class MessagesApiMessageSelectFormPageItems extends TypedCollection
{
    protected MessagesApiMessageFormSelectPageItem $type;
}
