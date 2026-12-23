<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62CapabilityCheckAsyncResponseCapa126fbea477e5f228;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62CapabilityCheckAsyncResponse extends DTO
{
    #[Required]
    public string $bulkId;

    #[Required]
    public B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62CapabilityCheckAsyncResponseCapa126fbea477e5f228 $capabilityCheckRequestStates;
}
