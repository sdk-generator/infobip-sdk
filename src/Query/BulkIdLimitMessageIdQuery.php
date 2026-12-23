<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class BulkIdLimitMessageIdQuery extends QueryParams
{
    public string $bulkId;

    public int $limit;

    public string $messageId;
}
