<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8RouteStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N1e938b22275568ebc747d21724b50c9be18ff5770eb33c37b76fda4633c14bdeRouteStatusRequest extends DTO
{
    #[Required]
    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8RouteStatus $routeStatus;
}
