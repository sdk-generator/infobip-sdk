<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{CallIconVisibility, CallbackPermissionStatus, CallingStatus};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CallingSettings extends DTO
{
    #[Required]
    public CallIconVisibility $callIconVisibility;

    #[Required]
    public CallbackPermissionStatus $callbackPermissionStatus;

    #[Required]
    public CallingStatus $status;
}
