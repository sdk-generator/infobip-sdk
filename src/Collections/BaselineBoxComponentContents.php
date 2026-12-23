<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\BaselineBoxComponent\Contents\Item;
use \TypedArray\TypedCollection;

final class BaselineBoxComponentContents extends TypedCollection
{
    protected Item $type;
}
