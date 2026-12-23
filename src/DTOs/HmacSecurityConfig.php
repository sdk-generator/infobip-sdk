<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{HmacAlgorithm, SecurityConfigType};
use \SDKRuntime\Models\DTO;

final class HmacSecurityConfig extends DTO
{
    public SecurityConfigType $type;

    public HmacAlgorithm $algorithm;

    public string $secretKey;
}
