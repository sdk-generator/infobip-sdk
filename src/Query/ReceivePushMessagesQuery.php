<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class ReceivePushMessagesQuery extends QueryParams
{
    public int $limit;
}
