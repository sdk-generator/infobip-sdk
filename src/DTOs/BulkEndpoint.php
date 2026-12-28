<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\BulkEndpointType;
use \SDKRuntime\Models\DTO;

final class BulkEndpoint extends DTO
{
    public BulkEndpointType $type;
}
