<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\PickerPageItem;
use \TypedArray\TypedCollection;

final class PickerPageItems extends TypedCollection
{
    protected PickerPageItem $type;
}
