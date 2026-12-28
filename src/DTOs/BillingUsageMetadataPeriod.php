<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BillingUsageMetadataPeriod extends DTO
{
    #[Required]
    public string $month;

    #[Required]
    public bool $volumeFinalized;
}
