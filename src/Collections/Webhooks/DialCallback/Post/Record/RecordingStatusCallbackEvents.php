<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Webhooks\DialCallback\Post\Record;

use \InfobipSDK\Enums\RecordingStatusEvent;
use \TypedArray\TypedCollection;

final class RecordingStatusCallbackEvents extends TypedCollection
{
    protected RecordingStatusEvent $type;
}
