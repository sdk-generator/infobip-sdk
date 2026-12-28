<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\SimulatorCallEndpointType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class SimulatorWhatsAppEndpoint extends DTO
{
    public SimulatorCallEndpointType $type;

    public StringMap $customData;

    #[Required, Length(min: 1)]
    public string $from;
}
