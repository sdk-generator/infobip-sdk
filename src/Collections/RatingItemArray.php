<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\RatingItem;
use \TypedArray\TypedCollection;

final class RatingItemArray extends TypedCollection
{
    protected RatingItem $type;
}
