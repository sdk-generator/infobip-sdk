<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\SubscriptionResponse;
use \TypedArray\TypedCollection;

final class SubscriptionResponseArray extends TypedCollection
{
    protected SubscriptionResponse $type;
}
