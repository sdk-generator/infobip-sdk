<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\PageMarketingSubscriptionResponse;
use \TypedArray\TypedCollection;

final class PagedMarketingSubscriptionsResponseResults extends TypedCollection
{
    protected PageMarketingSubscriptionResponse $type;
}
