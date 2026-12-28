<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\SubItemListElement;
use \TypedArray\TypedCollection;

final class SubItemListElementArray extends TypedCollection
{
    protected SubItemListElement $type;
}
