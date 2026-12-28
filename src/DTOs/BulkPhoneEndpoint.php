<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\BulkEndpointType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BulkPhoneEndpoint extends DTO
{
    public BulkEndpointType $type;

    #[Required]
    public string $phoneNumber;
}
