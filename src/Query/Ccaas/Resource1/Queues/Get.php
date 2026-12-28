<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Ccaas\Resource1\Queues;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $agentId;

    #[Range(max: 999)]
    public int $limit;

    public string $name;

    public string $orderBy;

    public int $page;

    public Strings $queueIds;

    public string $workingHoursId;
}
