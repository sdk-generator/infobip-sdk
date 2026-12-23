<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Type9;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CallRoutingApplication extends DTO
{
    #[Required]
    public string $correlationId;

    public string $endTime;

    public string $routeId;

    public string $routeName;

    public string $startTime;

    public Type9 $type;
}
