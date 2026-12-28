<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\SelectPageItem;
use \TypedArray\TypedCollection;

final class SelectPageItemArray extends TypedCollection
{
    protected SelectPageItem $type;
}
