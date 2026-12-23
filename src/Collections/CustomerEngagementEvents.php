<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\Event;
use \TypedArray\TypedCollection;

final class CustomerEngagementEvents extends TypedCollection
{
    protected Event $type;
}
