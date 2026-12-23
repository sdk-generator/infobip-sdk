<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class Aa47d40354ee197e21ffad52d2c543bd4f729e250360a844e476aa80deff7b6eVerification extends DTO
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
