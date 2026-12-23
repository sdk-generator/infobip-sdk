<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\RecordingServiceException\Cause\StackTrace\Item;
use \TypedArray\TypedCollection;

final class RecordingServiceExceptionCauseStackTrace extends TypedCollection
{
    protected Item $type;
}
