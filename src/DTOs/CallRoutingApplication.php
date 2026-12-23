<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\CallRoutingApplicationType;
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

    public CallRoutingApplicationType $type;
}
