<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\MessagesApiMessageFormPickerPageItem;
use \TypedArray\TypedCollection;

final class MessagesApiMessageFormPickerPageItemArray extends TypedCollection
{
    protected MessagesApiMessageFormPickerPageItem $type;
}
