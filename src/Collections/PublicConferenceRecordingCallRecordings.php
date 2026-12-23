<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\PublicCallRecording;
use \TypedArray\TypedCollection;

final class PublicConferenceRecordingCallRecordings extends TypedCollection
{
    protected PublicCallRecording $type;
}
