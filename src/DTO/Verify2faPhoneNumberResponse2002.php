<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\PinError;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class Verify2faPhoneNumberResponse2002 extends DTO
{
    #[ResponseOnly]
    public int $attemptsRemaining;

    #[ResponseOnly]
    public string $msisdn;

    #[ResponseOnly]
    public PinError $pinError;

    #[ResponseOnly]
    public string $pinId;

    #[ResponseOnly]
    public bool $verified;
}
