<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PageMarketingSubscriptionResponseArray;
use \InfobipSDK\DTOs\PagedMarketingSubscriptionsResponse\CursorPageInfo;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PagedMarketingSubscriptionsResponse extends DTO
{
    #[Required]
    public CursorPageInfo $cursor;

    #[Required]
    public PageMarketingSubscriptionResponseArray $results;
}
