<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\{Channel2, N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aCallDirection};
use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class GetMessagesQuery extends QueryParams
{
    public Channel2 $channel;

    public string $createdAfter;

    public string $createdBefore;

    public N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aCallDirection $direction;

    #[Range(max: 999)]
    public int $limit;

    public Strings $messageIds;

    public string $orderBy;

    public int $page;
}
