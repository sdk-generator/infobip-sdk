<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\PickerPageItem;
use \TypedArray\TypedCollection;

final class PickerPageItemArray extends TypedCollection
{
    protected PickerPageItem $type;
}
