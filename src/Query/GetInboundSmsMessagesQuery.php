<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class GetInboundSmsMessagesQuery extends QueryParams
{
    public string $applicationId;

    public string $campaignReferenceId;

    public string $entityId;

    #[Format('int32')]
    public int $limit;
}
