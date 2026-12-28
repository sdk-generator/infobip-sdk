<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Audit\Resource1\Logs\Export;

use \InfobipSDK\Enums\Item;
use \InfobipSDK\Enums\Audit\Resource1\Logs\Get\Action;
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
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
