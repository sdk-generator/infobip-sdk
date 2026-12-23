<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\RecordingFile3;
use \TypedArray\TypedCollection;

final class ConferenceRecordingComposedFiles extends TypedCollection
{
    protected RecordingFile3 $type;
}
