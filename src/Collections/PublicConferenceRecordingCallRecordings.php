<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\PublicCallRecording;
use \TypedArray\TypedCollection;

final class PublicConferenceRecordingCallRecordings extends TypedCollection
{
    protected PublicCallRecording $type;
}
