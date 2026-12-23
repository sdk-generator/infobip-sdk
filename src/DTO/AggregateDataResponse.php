<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{AggregateDataResponseColumns, AggregateDataResponseRows};
use \SDKRuntime\Attributes\{Format, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"columns":{"uniqueItems":true}}}')]
final class AggregateDataResponse extends DTO
{
    #[Required]
    public AggregateDataResponseColumns $columns;

    #[Required]
    public AggregateDataResponseRequestedPeriod $requestedPeriod;

    #[Required]
    public AggregateDataResponseRows $rows;

    #[Required, Format('int32')]
    public int $totalRows;
}
