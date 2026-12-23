<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\CallEndpointType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CallbackSipEndpoint extends DTO
{
    #[Required]
    public CallEndpointType $type;

    public StringMap $customHeaders;

    #[Length(min: 1)]
    public string $sipTrunkId;

    #[Length(min: 1)]
    public string $username;
}
