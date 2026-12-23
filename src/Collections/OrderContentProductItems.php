<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ProductItem;
use \TypedArray\TypedCollection;

final class OrderContentProductItems extends TypedCollection
{
    protected ProductItem $type;
}
