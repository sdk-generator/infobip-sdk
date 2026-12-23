<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\PublicConferenceRecording;
use \TypedArray\TypedCollection;

final class ConferenceRecordingPageResults extends TypedCollection
{
    protected PublicConferenceRecording $type;
}
