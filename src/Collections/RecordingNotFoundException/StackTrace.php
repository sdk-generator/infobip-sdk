<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\RecordingNotFoundException;

use \InfobipSDK\DTOs\RecordingNotFoundException\StackTrace\Item;
use \TypedArray\TypedCollection;

final class StackTrace extends TypedCollection
{
    protected Item $type;
}
