<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\CardApiData;
use \TypedArray\TypedCollection;

final class CarouselApiDataCards extends TypedCollection
{
    protected CardApiData $type;
}
