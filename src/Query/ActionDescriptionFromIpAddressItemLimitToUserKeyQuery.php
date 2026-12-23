<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\{Action, Item};
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class ActionDescriptionFromIpAddressItemLimitToUserKeyQuery extends QueryParams
{
    public Action $action;

    public string $description;

    public string $from;

    public string $ipAddress;

    public Item $item;

    #[Format('int32'), Range(min: 1, max: 10000)]
    public int $limit;

    public string $to;

    public string $userKey;
}
