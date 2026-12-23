<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\EndpointType2;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CallRoutingSipEndpoint extends DTO
{
    #[Required]
    public EndpointType2 $type;

    public StringMap $customHeaders;

    public string $from;

    public RingbackGeneration2 $ringbackGeneration;

    #[Length(min: 1)]
    public string $sipTrunkId;

    public string $username;
}
