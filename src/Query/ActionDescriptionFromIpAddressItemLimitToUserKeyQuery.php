<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\{
    N40143f8c1273929a779db5eeca48aaeec6583ec5c7f80b29e546fbb75ba02e1dAction,
    N40143f8c1273929a779db5eeca48aaeec6583ec5c7f80b29e546fbb75ba02e1dItem
};
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class ActionDescriptionFromIpAddressItemLimitToUserKeyQuery extends QueryParams
{
    public N40143f8c1273929a779db5eeca48aaeec6583ec5c7f80b29e546fbb75ba02e1dAction $action;

    public string $description;

    public string $from;

    public string $ipAddress;

    public N40143f8c1273929a779db5eeca48aaeec6583ec5c7f80b29e546fbb75ba02e1dItem $item;

    #[Format('int32'), Range(min: 1, max: 10000)]
    public int $limit;

    public string $to;

    public string $userKey;
}
