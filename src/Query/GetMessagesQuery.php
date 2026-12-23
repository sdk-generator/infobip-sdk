<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\{Channel5, Direction3};
use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class GetMessagesQuery extends QueryParams
{
    public Channel5 $channel;

    public string $createdAfter;

    public string $createdBefore;

    public Direction3 $direction;

    #[Range(max: 999)]
    public int $limit;

    public Strings $messageIds;

    public string $orderBy;

    public int $page;
}
