<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\QueryAggregateDataStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BillingUsageResult extends DTO
{
    public string $failureMessage;

    public BillingUsageMetadata $metadata;

    #[Required]
    public string $requestId;

    public AggregateDataResponse $response;

    #[Required]
    public QueryAggregateDataStatus $status;
}
