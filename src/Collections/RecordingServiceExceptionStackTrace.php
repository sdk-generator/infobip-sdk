<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\RecordingServiceExceptionStackTraceItem;
use \TypedArray\TypedCollection;

final class RecordingServiceExceptionStackTrace extends TypedCollection
{
    protected RecordingServiceExceptionStackTraceItem $type;
}
