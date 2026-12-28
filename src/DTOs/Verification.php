<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class Verification extends DTO
{
    #[ResponseOnly]
    public string $msisdn;

    #[ResponseOnly]
    public int $sentAt;

    #[ResponseOnly]
    public bool $verified;

    #[ResponseOnly]
    public int $verifiedAt;
}
