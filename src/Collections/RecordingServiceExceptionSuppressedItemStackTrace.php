<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\RecordingServiceExceptionSuppressedItemStackTraceItem;
use \TypedArray\TypedCollection;

final class RecordingServiceExceptionSuppressedItemStackTrace extends TypedCollection
{
    protected RecordingServiceExceptionSuppressedItemStackTraceItem $type;
}
