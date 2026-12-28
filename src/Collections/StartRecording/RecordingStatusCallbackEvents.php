<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\StartRecording;

use \InfobipSDK\Enums\RecordingStatusEvent;
use \TypedArray\TypedCollection;

final class RecordingStatusCallbackEvents extends TypedCollection
{
    protected RecordingStatusEvent $type;
}
