<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\BaselineBoxComponent;

use \InfobipSDK\DTOs\BaselineBoxComponent\Contents\Item;
use \TypedArray\TypedCollection;

final class Contents extends TypedCollection
{
    protected Item $type;
}
