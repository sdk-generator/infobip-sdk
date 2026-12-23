<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{HmacAlgorithm, SecurityConfigType};
use \SDKRuntime\Attributes\{RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class HmacUrlSecurityConfig extends DTO
{
    #[Required]
    public SecurityConfigType $type;

    public HmacAlgorithm $algorithm;

    #[RequestOnly]
    public string $secretKey;
}
