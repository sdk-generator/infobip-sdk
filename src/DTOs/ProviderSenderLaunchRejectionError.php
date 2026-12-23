<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProviderSenderLaunchRejectionError extends DTO
{
    #[Required]
    public string $details;

    #[Required]
    public string $key;

    #[Required]
    public string $reason;
}
