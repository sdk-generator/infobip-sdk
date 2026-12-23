<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\PageMarketingSubscriptionResponse;
use \TypedArray\TypedCollection;

final class PagedMarketingSubscriptionsResponseResults extends TypedCollection
{
    protected PageMarketingSubscriptionResponse $type;
}
