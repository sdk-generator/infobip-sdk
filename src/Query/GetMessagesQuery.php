<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\{CallDirection, Channel4};
use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class GetMessagesQuery extends QueryParams
{
    public Channel4 $channel;

    public string $createdAfter;

    public string $createdBefore;

    public CallDirection $direction;

    #[Range(max: 999)]
    public int $limit;

    public Strings $messageIds;

    public string $orderBy;

    public int $page;
}
