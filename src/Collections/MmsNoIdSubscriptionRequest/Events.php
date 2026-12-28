<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\MmsNoIdSubscriptionRequest;

use \InfobipSDK\DTOs\FormatAwareMmsEvents;
use \TypedArray\TypedCollection;

final class Events extends TypedCollection
{
    protected string|FormatAwareMmsEvents $type;
}
