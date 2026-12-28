<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\CallRecordingReadyProperties;

use \InfobipSDK\DTOs\CallRecordingReadyProperties\CallRecording;
use \TypedArray\TypedCollection;

final class CallRecordingArray extends TypedCollection
{
    protected CallRecording $type;
}
