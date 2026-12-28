<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Callrouting\Resource1\Recordings\Get;

use \InfobipSDK\DTOs\Callrouting\Resource1\Recordings\Get\CallRecording;
use \TypedArray\TypedCollection;

final class CallRecordingArray extends TypedCollection
{
    protected CallRecording $type;
}
