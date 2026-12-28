<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\MessagesApiMoEventFormItem;
use \TypedArray\TypedCollection;

final class MessagesApiMoEventFormItemArray extends TypedCollection
{
    protected MessagesApiMoEventFormItem $type;
}
