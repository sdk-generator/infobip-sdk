<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\SimulatorCallEndpointType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class SimulatorPhoneEndpoint extends DTO
{
    public SimulatorCallEndpointType $type;

    #[Required, Length(min: 1)]
    public string $from;
}
