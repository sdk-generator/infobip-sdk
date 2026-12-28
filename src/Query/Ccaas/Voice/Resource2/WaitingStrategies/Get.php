<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Ccaas\Voice\Resource2\WaitingStrategies;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public int $pageNumber;

    public int $pageSize;

    public string $queueId;

    public string $sortBy;

    public string $sortDirection;
}
