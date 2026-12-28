<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\CarouselColumn;
use \TypedArray\TypedCollection;

final class CarouselColumnArray extends TypedCollection
{
    protected CarouselColumn $type;
}
