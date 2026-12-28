<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\MobileIdentityNoIdSubscriptionRequest;

use \InfobipSDK\DTOs\FormatAwareMobileIdentityEvents;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected string|FormatAwareMobileIdentityEvents $type;
}
