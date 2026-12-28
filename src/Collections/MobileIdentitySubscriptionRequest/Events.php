<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\MobileIdentitySubscriptionRequest;

use \InfobipSDK\DTOs\FormatAwareMobileIdentityEvents;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected string|FormatAwareMobileIdentityEvents $type;
}
