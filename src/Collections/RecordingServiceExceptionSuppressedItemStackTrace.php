<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\RecordingServiceException\Suppressed\Item\StackTrace\Item;
use \TypedArray\TypedCollection;

final class RecordingServiceExceptionSuppressedItemStackTrace extends TypedCollection
{
    protected Item $type;
}
