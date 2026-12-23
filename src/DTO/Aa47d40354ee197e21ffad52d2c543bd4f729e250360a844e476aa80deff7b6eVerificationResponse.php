<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Aa47d40354ee197e21ffad52d2c543bd4f729e250360a844e476aa80deff7b6eVerificationResponseVerifications;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class Aa47d40354ee197e21ffad52d2c543bd4f729e250360a844e476aa80deff7b6eVerificationResponse extends DTO
{
    #[ResponseOnly]
    public Aa47d40354ee197e21ffad52d2c543bd4f729e250360a844e476aa80deff7b6eVerificationResponseVerifications $verifications;
}
