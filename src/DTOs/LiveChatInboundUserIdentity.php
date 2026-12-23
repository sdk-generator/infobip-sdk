<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\LiveChatInboundUserIdentityType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class LiveChatInboundUserIdentity extends DTO
{
    #[Required]
    public LiveChatInboundUserIdentityType $identityType;

    #[Required, Length(min: 1)]
    public string $identityValue;

    public string $pushRegistrationId;
}
