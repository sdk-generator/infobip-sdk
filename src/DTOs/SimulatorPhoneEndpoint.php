<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\SimulatorCallEndpointType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class SimulatorPhoneEndpoint extends DTO
{
    public SimulatorCallEndpointType $type;

    #[Length(min: 1)]
    public string $from;
}
