<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N17363474057d152577564d8587b079aa7bdd070a3f49746aea3319eb57a5830cApplicationConfiguration extends DTO
{
    public bool $allowMultiplePinVerifications;

    #[Format('int32')]
    public int $pinAttempts;

    public string $pinTimeToLive;

    public string $sendPinPerApplicationLimit;

    public string $sendPinPerPhoneNumberLimit;

    public string $verifyPinLimit;
}
