<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\VoiceVideoNoIdSubscriptionRequest;

use \InfobipSDK\Enums\SimpleVoiceVideoEvents;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected SimpleVoiceVideoEvents $type;
}
