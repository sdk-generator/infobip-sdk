<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\RecordingNotFoundExceptionSuppressedItemStackTraceItem;
use \TypedArray\TypedCollection;

final class RecordingNotFoundExceptionSuppressedItemStackTrace extends TypedCollection
{
    protected RecordingNotFoundExceptionSuppressedItemStackTraceItem $type;
}
