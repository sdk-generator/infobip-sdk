<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\BillingUsageMetadataBillingPeriods;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BillingUsageMetadata extends DTO
{
    #[Required]
    public BillingUsageMetadataBillingPeriods $billingPeriods;

    #[Required]
    public BillingUsageMetadataClientRequestedPeriod $clientRequestedPeriod;
}
