<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\CollectableApiModel;
use \TypedArray\TypedCollection;

final class CollectableApiModelArray extends TypedCollection
{
    protected CollectableApiModel $type;
}
