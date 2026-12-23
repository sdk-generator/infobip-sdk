<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CapabilityCheckAsyncResponseCapabilityCheckRequestStates;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CapabilityCheckAsyncResponse extends DTO
{
    #[Required]
    public string $bulkId;

    #[Required]
    public CapabilityCheckAsyncResponseCapabilityCheckRequestStates $capabilityCheckRequestStates;
}
