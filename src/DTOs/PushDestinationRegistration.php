<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\PushDestinationType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PushDestinationRegistration extends DTO
{
    #[Required]
    public PushDestinationType $type;

    public string $messageId;

    #[Required, Length(min: 1)]
    public string $pushRegistrationId;

    public bool $targetOnlyPrimaryDevices;
}
