<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\WebRTCCriteriaCustomData;
use \InfobipSDK\Enums\CriteriaType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class WebRTCCriteria extends DTO
{
    #[Required]
    public CriteriaType $type;

    public WebRTCCriteriaCustomData $customData;

    public string $identity;
}
