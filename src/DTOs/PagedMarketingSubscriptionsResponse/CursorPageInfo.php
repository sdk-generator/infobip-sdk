<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\PagedMarketingSubscriptionsResponse;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class CursorPageInfo extends DTO
{
    #[Format('int32')]
    public int $limit;

    public string $nextCursor;
}
