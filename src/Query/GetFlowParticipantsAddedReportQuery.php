<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class GetFlowParticipantsAddedReportQuery extends QueryParams
{
    public string $applicationId;

    public string $entityId;

    #[Required]
    public string $operationId;
}
