<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2AggregateDataRequestAggregateBy,
    N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2AggregateDataRequestMetrics
};
use \SDKRuntime\Attributes\{Items, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"aggregateBy":{"uniqueItems":true},"metrics":{"uniqueItems":true}}}')]
final class N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2AggregateDataRequest extends DTO
{
    #[Required]
    public N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2AggregateDataRequestAggregateBy $aggregateBy;

    #[Required]
    public N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2AggregateDataFilter $filterBy;

    #[Required, Items(min: 1)]
    public N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2AggregateDataRequestMetrics $metrics;
}
