<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Calls\Resource1\Bulks\Post\BulkEndpoint;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BulkCallRequest extends DTO
{
    #[Required]
    public BulkEndpoint $endpoint;

    public string $externalId;
}
