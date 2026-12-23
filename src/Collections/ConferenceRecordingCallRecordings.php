<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\CallRecording4;
use \TypedArray\TypedCollection;

final class ConferenceRecordingCallRecordings extends TypedCollection
{
    protected CallRecording4 $type;
}
