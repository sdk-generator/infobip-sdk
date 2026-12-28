<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Callrouting\Resource1\Routes\Get;

use \InfobipSDK\Enums\{HmacAlgorithm, UrlSecurityConfigType};
use \SDKRuntime\Attributes\{RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class HmacUrlSecurityConfig extends DTO
{
    #[Required]
    public UrlSecurityConfigType $type;

    #[Required]
    public HmacAlgorithm $algorithm;

    #[RequestOnly, Required]
    public string $secretKey;
}
