<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\OpenChannelNoIdSubscriptionRequest;

use \InfobipSDK\DTOs\FormatAwareOpenChannelEvents;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected string|FormatAwareOpenChannelEvents $type;
}
