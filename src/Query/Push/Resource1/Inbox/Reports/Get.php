<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Push\Resource1\Inbox\Reports;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public int $limit;
}
