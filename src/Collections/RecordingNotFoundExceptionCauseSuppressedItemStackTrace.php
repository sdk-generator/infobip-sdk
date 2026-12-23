<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\RecordingNotFoundException\Cause\Suppressed\Item\StackTrace\Item;
use \TypedArray\TypedCollection;

final class RecordingNotFoundExceptionCauseSuppressedItemStackTrace extends TypedCollection
{
    protected Item $type;
}
