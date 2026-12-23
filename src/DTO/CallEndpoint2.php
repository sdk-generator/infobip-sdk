<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\BulkEndpointType;
use \SDKRuntime\Models\DTO;

final class CallEndpoint2 extends DTO
{
    public BulkEndpointType $type;
}
