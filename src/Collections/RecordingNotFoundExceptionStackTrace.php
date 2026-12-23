<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\RecordingNotFoundException\StackTrace\Item;
use \TypedArray\TypedCollection;

final class RecordingNotFoundExceptionStackTrace extends TypedCollection
{
    protected Item $type;
}
