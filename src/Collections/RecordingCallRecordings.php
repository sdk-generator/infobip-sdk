<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\CallRecording;
use \TypedArray\TypedCollection;

final class RecordingCallRecordings extends TypedCollection
{
    protected CallRecording $type;
}
