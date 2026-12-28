<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\AggregateDataRequest\{AggregateBy, Metrics};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class AggregateDataRequest extends DTO
{
    #[Required]
    public AggregateBy $aggregateBy;

    #[Required]
    public AggregateDataFilter $filterBy;

    #[Required, Length(min: 1)]
    public Metrics $metrics;
}
