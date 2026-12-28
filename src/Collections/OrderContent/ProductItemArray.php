<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\OrderContent;

use \InfobipSDK\DTOs\OrderContent\ProductItem;
use \TypedArray\TypedCollection;

final class ProductItemArray extends TypedCollection
{
    protected ProductItem $type;
}
