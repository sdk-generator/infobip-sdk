<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class GetEmailDeliveryReportsQuery extends QueryParams
{
    public string $applicationId;

    public string $bulkId;

    public string $campaignReferenceId;

    public string $entityId;

    #[Range(max: 1000)]
    public int $limit;

    public string $messageId;
}
