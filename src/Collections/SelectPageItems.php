<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\SelectPageItem;
use \TypedArray\TypedCollection;

final class SelectPageItems extends TypedCollection
{
    protected SelectPageItem $type;
}
