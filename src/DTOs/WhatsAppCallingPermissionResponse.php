<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\WhatsAppCallingPermissionResponseActions;
use \InfobipSDK\Enums\CallingPermissionStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class WhatsAppCallingPermissionResponse extends DTO
{
    #[Required]
    public WhatsAppCallingPermissionResponseActions $actions;

    public string $expirationTime;

    #[Required]
    public CallingPermissionStatus $status;
}
