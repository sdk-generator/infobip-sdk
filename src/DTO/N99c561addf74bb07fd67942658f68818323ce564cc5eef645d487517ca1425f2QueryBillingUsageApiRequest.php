<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2QueryBillingUsageApiRequestAggregateBy;
use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"aggregateBy":{"uniqueItems":true}}}')]
final class N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2QueryBillingUsageApiRequest extends DTO
{
    public N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2QueryBillingUsageApiRequestAggregateBy $aggregateBy;

    #[Required]
    public N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2BillingUsageDataFilter $filterBy;

    public N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2BillingUsageQueryOptions $options;
}
