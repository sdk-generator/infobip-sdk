<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\CallEndpointType;
use \SDKRuntime\Models\DTO;

final class SipEndpoint2 extends DTO
{
    public CallEndpointType $type;

    public StringMap $customHeaders;

    public string $sipTrunkId;

    public string $username;
}
