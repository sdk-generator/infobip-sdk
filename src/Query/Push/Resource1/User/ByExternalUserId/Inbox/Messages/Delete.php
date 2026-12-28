<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Push\Resource1\User\ByExternalUserId\Inbox\Messages;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;

final class Delete extends QueryParams
{
    public string $bulkId;

    public string $campaignId;

    #[Length(max: 100)]
    public Strings $messageId;
}
