<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BillingUsageMetadataClientRequestedPeriod extends DTO
{
    #[Required]
    public string $sentSince;

    #[Required]
    public string $sentUntil;
}
