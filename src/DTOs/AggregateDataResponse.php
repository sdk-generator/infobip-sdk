<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{AggregateDataResponseColumns, AggregateDataResponseRows};
use \InfobipSDK\DTOs\AggregateDataResponse\RequestedPeriod;
use \SDKRuntime\Attributes\{Format, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"columns":{"uniqueItems":true}}}')]
final class AggregateDataResponse extends DTO
{
    #[Required]
    public AggregateDataResponseColumns $columns;

    #[Required]
    public RequestedPeriod $requestedPeriod;

    #[Required]
    public AggregateDataResponseRows $rows;

    #[Required, Format('int32')]
    public int $totalRows;
}
