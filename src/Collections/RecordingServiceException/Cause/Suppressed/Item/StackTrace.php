<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\RecordingServiceException\Cause\Suppressed\Item;

use \InfobipSDK\DTOs\RecordingServiceException\Cause\Suppressed\Item\StackTrace\Item;
use \TypedArray\TypedCollection;

final class StackTrace extends TypedCollection
{
    protected Item $type;
}
