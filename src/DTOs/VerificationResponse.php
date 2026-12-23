<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\VerificationResponseVerifications;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class VerificationResponse extends DTO
{
    #[ResponseOnly]
    public VerificationResponseVerifications $verifications;
}
