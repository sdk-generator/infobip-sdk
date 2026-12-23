<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\CapabilityCheckResponseCodeV2;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CapabilityCheckResult extends DTO
{
    #[Required]
    public string $bulkId;

    #[Required]
    public CapabilityCheckResponseCodeV2 $code;

    #[Required]
    public string $messageId;

    #[Required]
    public string $phoneNumber;
}
