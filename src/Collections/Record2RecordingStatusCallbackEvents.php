<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\RecordingStatusEvent;
use \TypedArray\TypedCollection;

final class Record2RecordingStatusCallbackEvents extends TypedCollection
{
    protected RecordingStatusEvent $type;
}
