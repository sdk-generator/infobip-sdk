<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Ccaas\Resource1\Conversations\ByConversationId\Messages;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\{CreateMessageApiRequestChannel, WebrtcDirection};
use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public CreateMessageApiRequestChannel $channel;

    public string $createdAfter;

    public string $createdBefore;

    public WebrtcDirection $direction;

    #[Range(max: 999)]
    public int $limit;

    public Strings $messageIds;

    public string $orderBy;

    public int $page;
}
