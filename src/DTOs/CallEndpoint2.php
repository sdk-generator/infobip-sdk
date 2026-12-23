<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\BulkEndpointType;
use \SDKRuntime\Models\DTO;

final class CallEndpoint2 extends DTO
{
    public BulkEndpointType $type;
}
