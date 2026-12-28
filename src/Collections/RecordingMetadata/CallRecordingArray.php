<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\RecordingMetadata;

use \InfobipSDK\DTOs\RecordingMetadata\CallRecording;
use \TypedArray\TypedCollection;

final class CallRecordingArray extends TypedCollection
{
    protected CallRecording $type;
}
