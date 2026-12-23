<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\FileRecording;
use \TypedArray\TypedCollection;

final class WebhookRecordingCallRecordings extends TypedCollection
{
    protected FileRecording $type;
}
