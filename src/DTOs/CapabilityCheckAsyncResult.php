<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CapabilityCheckAsyncResult extends DTO
{
    #[Required]
    public CapabilityCheckResult $capabilityCheckResult;

    public CapabilityCheckOptions $options;
}
