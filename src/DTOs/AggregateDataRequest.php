<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{AggregateDataRequestAggregateBy, AggregateDataRequestMetrics};
use \SDKRuntime\Attributes\{Items, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"aggregateBy":{"uniqueItems":true},"metrics":{"uniqueItems":true}}}')]
final class AggregateDataRequest extends DTO
{
    #[Required]
    public AggregateDataRequestAggregateBy $aggregateBy;

    #[Required]
    public AggregateDataFilter $filterBy;

    #[Required, Items(min: 1)]
    public AggregateDataRequestMetrics $metrics;
}
