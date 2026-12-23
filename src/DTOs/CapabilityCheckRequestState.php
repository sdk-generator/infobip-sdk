<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\StatusReason;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CapabilityCheckRequestState extends DTO
{
    #[Required]
    public string $messageId;

    #[Required]
    public string $phoneNumber;

    #[Required]
    public StatusReason $status;
}
