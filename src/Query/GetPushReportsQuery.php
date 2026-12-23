<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetPushReportsQuery extends QueryParams
{
    public string $bulkId;

    public int $limit;

    public string $messageId;
}
