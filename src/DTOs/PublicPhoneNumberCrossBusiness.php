<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{PublicHiyaPhoneNumberStatus, PublicHiyaReputationAvailability};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PublicPhoneNumberCrossBusiness extends DTO
{
    #[Required]
    public string $businessId;

    public PublicReputationDetail $currentReputation;

    public string $jobName;

    public string $lastUpdated;

    #[Required]
    public string $phoneNumber;

    public string $registered;

    public PublicHiyaReputationAvailability $reputationAvailable;

    #[Required]
    public PublicHiyaPhoneNumberStatus $status;
}
