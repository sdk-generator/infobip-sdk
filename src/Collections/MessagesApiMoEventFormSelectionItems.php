<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\MessagesApiMoEventFormItem;
use \TypedArray\TypedCollection;

final class MessagesApiMoEventFormSelectionItems extends TypedCollection
{
    protected MessagesApiMoEventFormItem $type;
}
