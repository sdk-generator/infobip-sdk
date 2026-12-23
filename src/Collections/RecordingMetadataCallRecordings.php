<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\CallRecording3;
use \TypedArray\TypedCollection;

final class RecordingMetadataCallRecordings extends TypedCollection
{
    protected CallRecording3 $type;
}
