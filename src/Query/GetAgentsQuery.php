<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\{
    N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187AgentRole,
    N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187AgentStatusGroup
};
use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class GetAgentsQuery extends QueryParams
{
    public Strings $agentIds;

    public N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187AgentStatusGroup $availability;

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

    public N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187AgentRole $role;

    public N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187AgentStatusGroup $status;

    public string $updatedAfter;

    public string $updatedBefore;
}
