<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\QueryBillingUsageApiRequest\AggregateBy;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class QueryBillingUsageApiRequest extends DTO
{
    public AggregateBy $aggregateBy;

    #[Required]
    public BillingUsageDataFilter $filterBy;

    public BillingUsageQueryOptions $options;
}
