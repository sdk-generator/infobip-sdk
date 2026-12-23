<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\QueryBillingUsageApiRequestAggregateBy;
use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"aggregateBy":{"uniqueItems":true}}}')]
final class QueryBillingUsageApiRequest extends DTO
{
    public QueryBillingUsageApiRequestAggregateBy $aggregateBy;

    #[Required]
    public BillingUsageDataFilter $filterBy;

    public BillingUsageQueryOptions $options;
}
