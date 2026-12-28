<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Numbers\Resource2\Numbers\ByNumberKey\Voice\EmergencyService\Status\Get\StatusResponse;
use \SDKRuntime\Models\DTO;

final class EmergencyAddressStatus extends DTO
{
    public StatusResponse $emergencyService;
}
