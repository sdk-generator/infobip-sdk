<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\CallEndpointType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class SipEndpoint extends DTO
{
    public CallEndpointType $type;

    public StringMap $customHeaders;

    #[Length(min: 1)]
    public string $sipTrunkId;

    #[Length(min: 1)]
    public string $username;
}
