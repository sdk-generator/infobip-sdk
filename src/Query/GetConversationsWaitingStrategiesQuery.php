<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetConversationsWaitingStrategiesQuery extends QueryParams
{
    public int $pageNumber;

    public int $pageSize;

    public string $queueId;

    public string $sortBy;

    public string $sortDirection;
}
