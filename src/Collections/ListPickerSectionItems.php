<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ListPickerItem;
use \TypedArray\TypedCollection;

final class ListPickerSectionItems extends TypedCollection
{
    protected ListPickerItem $type;
}
