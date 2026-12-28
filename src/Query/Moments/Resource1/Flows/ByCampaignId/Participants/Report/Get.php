<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Moments\Resource1\Flows\ByCampaignId\Participants\Report;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $applicationId;

    public string $entityId;

    #[Required]
    public string $operationId;
}
