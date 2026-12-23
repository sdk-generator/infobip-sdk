<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\N2fa\Resource2\Applications\ByAppId\Verifications\Get;

use \InfobipSDK\Collections\VerificationResponseVerifications;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class Response2002 extends DTO
{
    #[ResponseOnly]
    public VerificationResponseVerifications $verifications;
}
