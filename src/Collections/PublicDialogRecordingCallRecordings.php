<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\PublicCallRecording;
use \TypedArray\TypedCollection;

final class PublicDialogRecordingCallRecordings extends TypedCollection
{
    protected PublicCallRecording $type;
}
