<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\SmsNoIdSubscriptionRequest;

use \InfobipSDK\DTOs\FormatAwareSmsEvents;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected string|FormatAwareSmsEvents $type;
}
