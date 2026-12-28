<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\HorizontalVerticalBoxComponent;

use \InfobipSDK\DTOs\HorizontalVerticalBoxComponent\Contents\Item;
use \TypedArray\TypedCollection;

final class Contents extends TypedCollection
{
    protected Item $type;
}
