<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\RecordingNotFoundException\Suppressed\Item\StackTrace\Item;
use \TypedArray\TypedCollection;

final class RecordingNotFoundExceptionSuppressedItemStackTrace extends TypedCollection
{
    protected Item $type;
}
