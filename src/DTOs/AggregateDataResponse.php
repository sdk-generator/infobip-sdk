<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ColumnInfoArray;
use \InfobipSDK\Collections\AggregateDataResponse\Rows;
use \InfobipSDK\DTOs\AggregateDataResponse\RequestedPeriod;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class AggregateDataResponse extends DTO
{
    #[Required]
    public ColumnInfoArray $columns;

    #[Required]
    public RequestedPeriod $requestedPeriod;

    #[Required]
    public Rows $rows;

    #[Required, Format('int32')]
    public int $totalRows;
}
