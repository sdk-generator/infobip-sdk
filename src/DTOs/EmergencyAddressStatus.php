<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\EmergencyAddressStatus\StatusResponse;
use \SDKRuntime\Models\DTO;

final class EmergencyAddressStatus extends DTO
{
    public StatusResponse $emergencyService;
}
