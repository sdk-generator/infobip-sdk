<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\VerificationArray;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class VerificationResponse extends DTO
{
    #[ResponseOnly]
    public VerificationArray $verifications;
}
