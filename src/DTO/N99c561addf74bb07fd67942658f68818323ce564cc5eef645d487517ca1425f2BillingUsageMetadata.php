<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2BillingUsageMetadataBillingPeriods;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2BillingUsageMetadata extends DTO
{
    #[Required]
    public N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2BillingUsageMetadataBillingPeriods $billingPeriods;

    #[Required]
    public N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2BillingUsageMetadataClientRequestedPeriod $clientRequestedPeriod;
}
