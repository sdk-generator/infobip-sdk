<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\Product;
use \TypedArray\TypedCollection;

final class ProductArray extends TypedCollection
{
    protected Product $type;
}
