<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\RecordingServiceExceptionCauseStackTraceItem;
use \TypedArray\TypedCollection;

final class RecordingServiceExceptionCauseStackTrace extends TypedCollection
{
    protected RecordingServiceExceptionCauseStackTraceItem $type;
}
