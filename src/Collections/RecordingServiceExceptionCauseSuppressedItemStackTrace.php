<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\RecordingServiceExceptionCauseSuppressedItemStackTraceItem;
use \TypedArray\TypedCollection;

final class RecordingServiceExceptionCauseSuppressedItemStackTrace extends TypedCollection
{
    protected RecordingServiceExceptionCauseSuppressedItemStackTraceItem $type;
}
