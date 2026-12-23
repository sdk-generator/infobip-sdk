<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\SimulatorCallEndpointType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class SimulatorSipEndpoint extends DTO
{
    public SimulatorCallEndpointType $type;

    #[Length(min: 1)]
    public string $from;

    public StringMap $headers;

    public string $sipTrunkId;
}
