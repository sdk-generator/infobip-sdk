<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\RecordingPage;

use \InfobipSDK\DTOs\RecordingPage\CallRecording;
use \TypedArray\TypedCollection;

final class CallRecordingArray extends TypedCollection
{
    protected CallRecording $type;
}
