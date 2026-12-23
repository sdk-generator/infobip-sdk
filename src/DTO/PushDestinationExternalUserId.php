<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\PushDestinationType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PushDestinationExternalUserId extends DTO
{
    #[Required]
    public PushDestinationType $type;

    #[Length(min: 1)]
    public string $externalUserId;

    public string $messageId;

    public bool $targetOnlyPrimaryDevices;
}
