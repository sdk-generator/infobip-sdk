<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\{E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2ConversationPriority, Status8};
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

    public E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2ConversationPriority $priority;

    public Strings $queueIds;

    public Status8 $status;

    public Strings $tagNames;

    public string $updatedAfter;

    public string $updatedBefore;
}
