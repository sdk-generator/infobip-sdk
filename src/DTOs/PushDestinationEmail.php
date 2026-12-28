<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\PushDestinationType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PushDestinationEmail extends DTO
{
    #[Required]
    public PushDestinationType $type;

    #[Required, Length(min: 1)]
    public string $email;

    public string $messageId;

    public bool $targetOnlyPrimaryDevices;
}
