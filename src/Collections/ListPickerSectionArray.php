<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ListPickerSection;
use \TypedArray\TypedCollection;

final class ListPickerSectionArray extends TypedCollection
{
    protected ListPickerSection $type;
}
