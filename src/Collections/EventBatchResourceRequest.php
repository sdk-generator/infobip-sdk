<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\EventBatchResourceRequest\Item;
use \TypedArray\TypedCollection;

final class EventBatchResourceRequest extends TypedCollection
{
    protected Item $type;
}
