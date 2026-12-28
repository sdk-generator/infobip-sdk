<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\AppleMessagesForBusinessNoIdSubscriptionRequest;

use \InfobipSDK\DTOs\FormatAwareAppleMessagesForBusinessEvents;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected string|FormatAwareAppleMessagesForBusinessEvents $type;
}
