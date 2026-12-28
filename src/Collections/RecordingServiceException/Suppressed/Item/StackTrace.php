<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\RecordingServiceException\Suppressed\Item;

use \InfobipSDK\DTOs\RecordingServiceException\Suppressed\Item\StackTrace\Item;
use \TypedArray\TypedCollection;

final class StackTrace extends TypedCollection
{
    protected Item $type;
}
