<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PagedMarketingSubscriptionsResponseResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PagedMarketingSubscriptionsResponse extends DTO
{
    #[Required]
    public CursorPageInfo3 $cursor;

    #[Required]
    public PagedMarketingSubscriptionsResponseResults $results;
}
