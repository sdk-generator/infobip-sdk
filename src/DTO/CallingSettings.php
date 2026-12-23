<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{CallIconVisibility, RouteStatus};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CallingSettings extends DTO
{
    #[Required]
    public CallIconVisibility $callIconVisibility;

    #[Required]
    public RouteStatus $callbackPermissionStatus;

    #[Required]
    public RouteStatus $status;
}
