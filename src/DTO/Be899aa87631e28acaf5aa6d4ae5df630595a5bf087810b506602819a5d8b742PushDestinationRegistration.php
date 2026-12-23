<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushDestinationType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushDestinationRegistration extends DTO
{
    #[Required]
    public Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushDestinationType $type;

    public string $messageId;

    #[Length(min: 1)]
    public string $pushRegistrationId;

    public bool $targetOnlyPrimaryDevices;
}
