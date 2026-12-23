<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\{ConversationPriority, Status9};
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

    public ConversationPriority $priority;

    public Strings $queueIds;

    public Status9 $status;

    public Strings $tagNames;

    public string $updatedAfter;

    public string $updatedBefore;
}
