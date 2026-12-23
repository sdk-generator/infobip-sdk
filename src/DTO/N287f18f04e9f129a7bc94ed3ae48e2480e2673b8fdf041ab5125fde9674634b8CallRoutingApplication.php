<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Type7;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8CallRoutingApplication extends DTO
{
    #[Required]
    public string $correlationId;

    public string $endTime;

    public string $routeId;

    public string $routeName;

    public string $startTime;

    public Type7 $type;
}
