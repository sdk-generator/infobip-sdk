<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\CallbackEndpointType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CallbackEndpoint extends DTO
{
    #[Required]
    public CallbackEndpointType $type;
}
