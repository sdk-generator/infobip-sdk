<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\CallRecording4;
use \TypedArray\TypedCollection;

final class ConferenceRecordingCallRecordings extends TypedCollection
{
    protected CallRecording4 $type;
}
