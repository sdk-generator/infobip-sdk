<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class ApplicationIdBulkIdCampaignReferenceIdEntityIdLimitMessageIdQuery extends QueryParams
{
    public string $applicationId;

    public string $bulkId;

    public string $campaignReferenceId;

    public string $entityId;

    #[Format('int32'), Range(max: 1000)]
    public int $limit;

    public string $messageId;
}
