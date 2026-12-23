<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\Items;
use \SDKRuntime\Request\QueryParams;

final class DeletePushInboxUserMessageQuery extends QueryParams
{
    public string $bulkId;

    public string $campaignId;

    #[Items(max: 100)]
    public Strings $messageId;
}
