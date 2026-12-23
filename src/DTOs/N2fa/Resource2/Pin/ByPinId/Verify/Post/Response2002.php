<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\N2fa\Resource2\Pin\ByPinId\Verify\Post;

use \InfobipSDK\Enums\PinError;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class Response2002 extends DTO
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
