<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\RouteStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RouteStatusRequest extends DTO
{
    #[Required]
    public RouteStatus $routeStatus;
}
