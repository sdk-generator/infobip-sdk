<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\MessagesApiMessageFormPickerPageItem;
use \TypedArray\TypedCollection;

final class MessagesApiMessagePickerFormPageItems extends TypedCollection
{
    protected MessagesApiMessageFormPickerPageItem $type;
}
