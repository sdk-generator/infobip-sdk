<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\RecordingServiceException\StackTrace\Item;
use \TypedArray\TypedCollection;

final class RecordingServiceExceptionStackTrace extends TypedCollection
{
    protected Item $type;
}
