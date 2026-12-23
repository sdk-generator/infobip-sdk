<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\PushDestinationType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PushDestinationPhoneNumber extends DTO
{
    #[Required]
    public PushDestinationType $type;

    public string $messageId;

    #[Length(min: 1)]
    public string $phoneNumber;

    public bool $targetOnlyPrimaryDevices;
}
