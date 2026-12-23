<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\Subscription2;
use \TypedArray\TypedCollection;

final class SubscriptionPageResults extends TypedCollection
{
    protected Subscription2 $type;
}
