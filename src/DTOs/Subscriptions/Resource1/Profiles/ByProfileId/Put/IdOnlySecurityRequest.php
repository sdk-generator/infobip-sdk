<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Subscriptions\Resource1\Profiles\ByProfileId\Put;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class IdOnlySecurityRequest extends DTO
{
    #[Required, Length(min: 1, max: 255)]
    public string $authId;
}
