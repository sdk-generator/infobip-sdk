<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611PublicHiyaReputationAvailability;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Eb9826dda36bfa834ba8eec2d30e3749cbed4dee9bcabc5eb783ccaddacf60a3PublicReputation extends DTO
{
    public string $businessId;

    public Eb9826dda36bfa834ba8eec2d30e3749cbed4dee9bcabc5eb783ccaddacf60a3PublicReputationDetail $currentReputation;

    #[Required]
    public string $phoneNumber;

    #[Required]
    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611PublicHiyaReputationAvailability $reputationAvailable;
}
