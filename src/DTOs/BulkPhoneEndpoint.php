<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\BulkEndpointType;
use \SDKRuntime\Models\DTO;

final class BulkPhoneEndpoint extends DTO
{
    public BulkEndpointType $type;

    public string $phoneNumber;
}
