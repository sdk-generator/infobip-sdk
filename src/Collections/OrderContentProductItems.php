<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ProductItem;
use \TypedArray\TypedCollection;

final class OrderContentProductItems extends TypedCollection
{
    protected ProductItem $type;
}
