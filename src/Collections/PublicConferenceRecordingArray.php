<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\PublicConferenceRecording;
use \TypedArray\TypedCollection;

final class PublicConferenceRecordingArray extends TypedCollection
{
    protected PublicConferenceRecording $type;
}
