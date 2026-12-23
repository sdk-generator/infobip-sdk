<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\CarouselColumn;
use \TypedArray\TypedCollection;

final class CarouselLineTemplatePayloadColumns extends TypedCollection
{
    protected CarouselColumn $type;
}
