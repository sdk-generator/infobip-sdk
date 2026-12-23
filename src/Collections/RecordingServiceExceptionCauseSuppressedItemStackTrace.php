<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\RecordingServiceException\Cause\Suppressed\Item\StackTrace\Item;
use \TypedArray\TypedCollection;

final class RecordingServiceExceptionCauseSuppressedItemStackTrace extends TypedCollection
{
    protected Item $type;
}
