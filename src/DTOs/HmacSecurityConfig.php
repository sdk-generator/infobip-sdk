<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{HmacAlgorithm, SecurityConfigType};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class HmacSecurityConfig extends DTO
{
    public SecurityConfigType $type;

    #[Required]
    public HmacAlgorithm $algorithm;

    #[Required]
    public string $secretKey;
}
