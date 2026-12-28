<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Mms\Resource1\Inbox\Reports;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $applicationId;

    public string $entityId;

    #[Format('int32')]
    public int $limit;
}
