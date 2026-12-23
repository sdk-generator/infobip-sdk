<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\QueryAggregateDataStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class QueryAggregateDataResult extends DTO
{
    public string $failureMessage;

    #[Required]
    public string $requestId;

    public AggregateDataResponse $response;

    #[Required]
    public QueryAggregateDataStatus $status;
}
