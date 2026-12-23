<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CapabilityCheckSyncResponseCapabilityCheckResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CapabilityCheckSyncResponse extends DTO
{
    #[Required]
    public CapabilityCheckSyncResponseCapabilityCheckResults $capabilityCheckResults;

    public CapabilityCheckOptions $options;
}
