<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\BillingUsageMetadata;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ClientRequestedPeriod extends DTO
{
    #[Required]
    public string $sentSince;

    #[Required]
    public string $sentUntil;
}
