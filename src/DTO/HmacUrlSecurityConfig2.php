<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{HmacAlgorithm, SecurityConfigType};
use \SDKRuntime\Models\DTO;

final class HmacUrlSecurityConfig2 extends DTO
{
    public SecurityConfigType $type;

    public HmacAlgorithm $algorithm;

    public string $secretKey;
}
