<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Calls\Resource1\Bulks\Post;

use \InfobipSDK\Enums\BulkEndpointType;
use \SDKRuntime\Models\DTO;

final class BulkEndpoint extends DTO
{
    public BulkEndpointType $type;
}
