<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class ApplicationConfiguration extends DTO
{
    public bool $allowMultiplePinVerifications;

    #[Format('int32')]
    public int $pinAttempts;

    public string $pinTimeToLive;

    public string $sendPinPerApplicationLimit;

    public string $sendPinPerPhoneNumberLimit;

    public string $verifyPinLimit;
}
