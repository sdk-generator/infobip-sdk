<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\Ccaas\Resource1\Conversations\ByConversationId\Messages\Get\{QueryChannel, QueryDirection};
use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class GetMessagesQuery extends QueryParams
{
    public QueryChannel $channel;

    public string $createdAfter;

    public string $createdBefore;

    public QueryDirection $direction;

    #[Range(max: 999)]
    public int $limit;

    public Strings $messageIds;

    public string $orderBy;

    public int $page;
}
