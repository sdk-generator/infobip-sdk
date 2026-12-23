<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\WhatsAppCriteriaCustomData;
use \InfobipSDK\Enums\CriteriaType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class WhatsAppCriteria extends DTO
{
    #[Required]
    public CriteriaType $type;

    public WhatsAppCriteriaCustomData $customData;

    public string $from;
}
