<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Email\Resource1\Reports;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $applicationId;

    public string $bulkId;

    public string $campaignReferenceId;

    public string $entityId;

    #[Range(max: 1000)]
    public int $limit;

    public string $messageId;
}
