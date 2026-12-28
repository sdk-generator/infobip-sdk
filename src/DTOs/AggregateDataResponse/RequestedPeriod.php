<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\AggregateDataResponse;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RequestedPeriod extends DTO
{
    #[Required]
    public string $sentSince;

    #[Required]
    public string $sentUntil;
}
