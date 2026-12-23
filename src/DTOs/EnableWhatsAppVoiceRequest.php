<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{CallIconVisibility, CallbackPermissionStatus};
use \SDKRuntime\Models\DTO;

final class EnableWhatsAppVoiceRequest extends DTO
{
    public CallIconVisibility $callIconVisibility;

    public CallbackPermissionStatus $callbackPermissionStatus;
}
