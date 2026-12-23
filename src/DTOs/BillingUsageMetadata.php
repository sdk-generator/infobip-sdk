<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BillingUsageMetadataBillingPeriods;
use \InfobipSDK\DTOs\BillingUsageMetadata\ClientRequestedPeriod;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BillingUsageMetadata extends DTO
{
    #[Required]
    public BillingUsageMetadataBillingPeriods $billingPeriods;

    #[Required]
    public ClientRequestedPeriod $clientRequestedPeriod;
}
