<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\VerificationResponseVerifications;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class Get2faVerificationStatusResponse2002 extends DTO
{
    #[ResponseOnly]
    public VerificationResponseVerifications $verifications;
}
