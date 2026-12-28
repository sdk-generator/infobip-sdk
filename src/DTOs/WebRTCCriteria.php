<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CustomDataEntryArray;
use \InfobipSDK\Enums\CriteriaType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class WebRTCCriteria extends DTO
{
    #[Required]
    public CriteriaType $type;

    public CustomDataEntryArray $customData;

    public string $identity;
}
