<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\StringMap;
use \SDKRuntime\Attributes\{RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class Aa47d40354ee197e21ffad52d2c543bd4f729e250360a844e476aa80deff7b6eStartEmailAuthenticationRequest extends DTO
{
    #[Required]
    public string $applicationId;

    public string $from;

    #[RequestOnly]
    public StringMap $landingPagePlaceholders;

    #[Required]
    public string $messageId;

    public StringMap $placeholders;

    #[Required]
    public string $to;
}
