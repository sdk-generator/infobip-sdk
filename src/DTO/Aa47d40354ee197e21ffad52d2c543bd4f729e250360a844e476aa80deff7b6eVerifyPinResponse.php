<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\C3b21d2ffef2552e10577daa67c904ac80618665b001ef386a4faefc515e78f3PinError;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class Aa47d40354ee197e21ffad52d2c543bd4f729e250360a844e476aa80deff7b6eVerifyPinResponse extends DTO
{
    #[ResponseOnly]
    public int $attemptsRemaining;

    #[ResponseOnly]
    public string $msisdn;

    #[ResponseOnly]
    public C3b21d2ffef2552e10577daa67c904ac80618665b001ef386a4faefc515e78f3PinError $pinError;

    #[ResponseOnly]
    public string $pinId;

    #[ResponseOnly]
    public bool $verified;
}
