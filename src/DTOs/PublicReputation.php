<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\PublicHiyaReputationAvailability;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PublicReputation extends DTO
{
    public string $businessId;

    public PublicReputationDetail $currentReputation;

    #[Required]
    public string $phoneNumber;

    #[Required]
    public PublicHiyaReputationAvailability $reputationAvailable;
}
