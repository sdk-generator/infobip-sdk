<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\RecordingNotFoundException\Cause;

use \InfobipSDK\DTOs\RecordingNotFoundException\Cause\StackTrace\Item;
use \TypedArray\TypedCollection;

final class StackTrace extends TypedCollection
{
    protected Item $type;
}
