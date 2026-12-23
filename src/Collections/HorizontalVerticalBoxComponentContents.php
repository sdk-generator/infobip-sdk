<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\HorizontalVerticalBoxComponent\Contents\Item;
use \TypedArray\TypedCollection;

final class HorizontalVerticalBoxComponentContents extends TypedCollection
{
    protected Item $type;
}
