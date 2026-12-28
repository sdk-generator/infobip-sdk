<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Ccaas\Resource1\Agents;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\Ccaas\Resource1\Agents\Get\{QueryAvailability, QueryRole, QueryStatus};
use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public Strings $agentIds;

    public QueryAvailability $availability;

    public string $createdAfter;

    public string $createdBefore;

    public string $displayName;

    public string $email;

    public bool $enabled;

    #[Range(max: 999)]
    public int $limit;

    public string $orderBy;

    public int $page;

    public Strings $queueIds;

    public QueryRole $role;

    public QueryStatus $status;

    public string $updatedAfter;

    public string $updatedBefore;
}
