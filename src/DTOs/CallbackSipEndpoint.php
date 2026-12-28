<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\CallbackEndpointType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CallbackSipEndpoint extends DTO
{
    #[Required]
    public CallbackEndpointType $type;

    public StringMap $customHeaders;

    #[Required, Length(min: 1)]
    public string $sipTrunkId;

    #[Required, Length(min: 1)]
    public string $username;
}
