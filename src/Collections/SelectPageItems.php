<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\SelectPageItem;
use \TypedArray\TypedCollection;

final class SelectPageItems extends TypedCollection
{
    protected SelectPageItem $type;
}
