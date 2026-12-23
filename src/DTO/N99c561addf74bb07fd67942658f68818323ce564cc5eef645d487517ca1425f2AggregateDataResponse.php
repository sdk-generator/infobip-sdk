<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2AggregateDataResponseColumns,
    N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2AggregateDataResponseRows
};
use \SDKRuntime\Attributes\{Format, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"columns":{"uniqueItems":true}}}')]
final class N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2AggregateDataResponse extends DTO
{
    #[Required]
    public N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2AggregateDataResponseColumns $columns;

    #[Required]
    public N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2AggregateDataResponseRequestedPeriod $requestedPeriod;

    #[Required]
    public N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2AggregateDataResponseRows $rows;

    #[Required, Format('int32')]
    public int $totalRows;
}
