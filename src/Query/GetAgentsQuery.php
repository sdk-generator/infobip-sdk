<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\{Availability, Role2, Status20};
use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class GetAgentsQuery extends QueryParams
{
    public Strings $agentIds;

    public Availability $availability;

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

    public Role2 $role;

    public Status20 $status;

    public string $updatedAfter;

    public string $updatedBefore;
}
