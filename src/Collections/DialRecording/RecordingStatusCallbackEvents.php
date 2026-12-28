<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\DialRecording;

use \InfobipSDK\Enums\RecordingStatusEvent;
use \TypedArray\TypedCollection;

final class RecordingStatusCallbackEvents extends TypedCollection
{
    protected RecordingStatusEvent $type;
}
