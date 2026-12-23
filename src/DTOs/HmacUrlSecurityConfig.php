<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{HmacAlgorithm, UrlSecurityConfigType};
use \SDKRuntime\Attributes\{RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class HmacUrlSecurityConfig extends DTO
{
    #[Required]
    public UrlSecurityConfigType $type;

    public HmacAlgorithm $algorithm;

    #[RequestOnly]
    public string $secretKey;
}
