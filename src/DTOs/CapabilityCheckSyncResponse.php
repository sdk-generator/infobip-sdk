<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CapabilityCheckSyncResultArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CapabilityCheckSyncResponse extends DTO
{
    #[Required]
    public CapabilityCheckSyncResultArray $capabilityCheckResults;

    public CapabilityCheckOptions $options;
}
