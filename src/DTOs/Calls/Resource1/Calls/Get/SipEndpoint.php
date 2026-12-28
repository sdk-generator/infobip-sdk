<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Calls\Resource1\Calls\Get;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\CallEndpointType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SipEndpoint extends DTO
{
    public CallEndpointType $type;

    public StringMap $customHeaders;

    #[Required]
    public string $sipTrunkId;

    #[Required]
    public string $username;
}
