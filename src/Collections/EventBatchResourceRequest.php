<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\EventBatchResourceRequestItem;
use \TypedArray\TypedCollection;

final class EventBatchResourceRequest extends TypedCollection
{
    protected EventBatchResourceRequestItem $type;
}
