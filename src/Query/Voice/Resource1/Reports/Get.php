<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Voice\Resource1\Reports;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $bulkId;

    public int $limit;

    public string $messageId;
}
