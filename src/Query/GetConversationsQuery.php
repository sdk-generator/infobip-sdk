<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\{Priority, Status14};
use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class GetConversationsQuery extends QueryParams
{
    public string $agentId;

    public string $closedAfter;

    public string $closedBefore;

    public Strings $conversationIds;

    public string $createdAfter;

    public string $createdBefore;

    #[Range(max: 999)]
    public int $limit;

    public string $orderBy;

    public int $page;

    public Priority $priority;

    public Strings $queueIds;

    public Status14 $status;

    public Strings $tagNames;

    public string $updatedAfter;

    public string $updatedBefore;
}
