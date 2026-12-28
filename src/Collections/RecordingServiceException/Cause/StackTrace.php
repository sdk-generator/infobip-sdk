<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\RecordingServiceException\Cause;

use \InfobipSDK\DTOs\RecordingServiceException\Cause\StackTrace\Item;
use \TypedArray\TypedCollection;

final class StackTrace extends TypedCollection
{
    protected Item $type;
}
