<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\RatingItem;
use \TypedArray\TypedCollection;

final class RatingItems extends TypedCollection
{
    protected RatingItem $type;
}
