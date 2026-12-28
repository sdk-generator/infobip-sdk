<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Ccaas\Resource1\Conversations;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\{ClosedConversationEventPayloadPriority, ConversationApiModelStatus};
use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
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

    public ClosedConversationEventPayloadPriority $priority;

    public Strings $queueIds;

    public ConversationApiModelStatus $status;

    public Strings $tagNames;

    public string $updatedAfter;

    public string $updatedBefore;
}
