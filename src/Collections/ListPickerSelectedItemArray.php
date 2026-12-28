<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ListPickerSelectedItem;
use \TypedArray\TypedCollection;

final class ListPickerSelectedItemArray extends TypedCollection
{
    protected ListPickerSelectedItem $type;
}
