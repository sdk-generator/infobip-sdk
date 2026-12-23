<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class GetInboundMmsMessagesQuery extends QueryParams
{
    public string $applicationId;

    public string $entityId;

    #[Format('int32')]
    public int $limit;
}
