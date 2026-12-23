<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\RecordingNotFoundException\Cause\StackTrace\Item;
use \TypedArray\TypedCollection;

final class RecordingNotFoundExceptionCauseStackTrace extends TypedCollection
{
    protected Item $type;
}
