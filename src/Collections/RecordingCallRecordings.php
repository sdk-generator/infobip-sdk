<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\CallRecording;
use \TypedArray\TypedCollection;

final class RecordingCallRecordings extends TypedCollection
{
    protected CallRecording $type;
}
