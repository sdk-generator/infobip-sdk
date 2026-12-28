<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\PinError;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class VerifyPinResponse extends DTO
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
